<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Project;
use App\Models\Quote;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\QuoteLifecycleMail;

class QuoteService
{
    public function __construct(
        private NotificationService $notificationService,
    ) {}

    public function sendQuoteToCustomer(Quote $quote): void
    {
        $oldStatus = $quote->status;
        $quote->update(['status' => 'sent', 'sent_at' => now()]);

        if ($quote->customer && $quote->customer->email && \App\Support\EmailTemplates::isActive('quote_sent')) {
            $locale = $quote->customer->language ?: app()->getLocale();
            try {
                $pdf = \App\Support\EmailTemplates::inLocale($locale, fn () => $this->generateQuotePdf($quote));
                Mail::to($quote->customer->email, $quote->customer->contact_name ?? 'Customer')
                    ->locale($locale)
                    ->send(new \App\Mail\QuoteSentMail($quote, $pdf));
            } catch (\Exception $e) {
                \Log::error('Failed to send quote email: ' . $e->getMessage());
            }
        }

        $this->notificationService->quoteStatusChanged($quote, $oldStatus, 'sent');
    }

    /**
     * خطوة 2: إدارة توافق على العرض → يصبح active (صالح 30 يوماً)
     */
    public function approveQuote(Quote $quote, ?string $message = null): void
    {
        $oldStatus = $quote->status;
        $quote->update([
            'status' => Quote::STATUS_ACTIVE,
            'activated_at' => now(),
            'sent_at' => $quote->sent_at ?? now(),
            'valid_until' => now()->addDays(30),
        ]);

        $this->sendLifecycleEmail($quote, 'active', $message);
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, Quote::STATUS_ACTIVE);
    }

    /**
     * خطوة 3: العميل يرفض العرض → rejected مع السبب + بدائل
     */
    public function rejectQuote(Quote $quote, ?string $reason = null, ?string $alternatives = null): void
    {
        $oldStatus = $quote->status;
        $quote->update([
            'status' => Quote::STATUS_REJECTED,
            'rejected_at' => now(),
            'rejection_reason' => $reason,
            'rejection_alternatives' => $alternatives,
        ]);

        $this->updateCustomerLifecycle($quote->customer, 'lost');
        $this->sendLifecycleEmail($quote, 'rejected', $reason, $alternatives);
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, Quote::STATUS_REJECTED);
    }

    /**
     * خطوة 3: العميل يوافق ويختار الأيام/الساعات المتاحة → under_review
     */
    public function customerApproveWithAvailability(Quote $quote, array $availability): void
    {
        $oldStatus = $quote->status;
        $quote->update([
            'status' => Quote::STATUS_UNDER_REVIEW,
            'accepted_at' => now(),
            'review_started_at' => now(),
            'submitted_availability' => $availability,
        ]);

        $this->updateCustomerLifecycle($quote->customer, 'negotiating');
        $this->sendLifecycleEmail($quote, 'under_review');
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, Quote::STATUS_UNDER_REVIEW);
    }

    /**
     * خطوة 4: بعد المعاينة، إدارة توافق → in_execution
     */
    public function markInExecution(Quote $quote, ?string $message = null): void
    {
        $oldStatus = $quote->status;
        $quote->update(['status' => Quote::STATUS_IN_EXECUTION]);

        $this->updateCustomerLifecycle($quote->customer, 'won');
        $this->convertToProject($quote);
        $this->sendLifecycleEmail($quote, 'in_execution', $message);
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, Quote::STATUS_IN_EXECUTION);
    }

    public function customerCanApprove(Quote $quote): bool
    {
        return $quote->isActive();
    }

    private function sendLifecycleEmail(Quote $quote, string $stage, ?string $message = null, ?string $alternatives = null): void
    {
        if (!$quote->customer || !$quote->customer->email) {
            return;
        }
        $mail = new QuoteLifecycleMail($quote, $stage, $message, $alternatives);
        if (!\App\Support\EmailTemplates::isActive($mail->templateKey())) {
            return;
        }

        try {
            Mail::to($quote->customer->email, $quote->customer->contact_name ?? 'Customer')
                ->locale($quote->customer->language ?: app()->getLocale())
                ->send($mail);
        } catch (\Exception $e) {
            \Log::error("Failed to send quote lifecycle email ({$stage}): " . $e->getMessage());
        }
    }

    public function acceptQuote(Quote $quote): Order
    {
        $oldStatus = $quote->status;
        $quote->update([
            'status' => Quote::STATUS_COMPLETED,
            'accepted_at' => now(),
        ]);

        $order = $this->convertToOrder($quote);
        $this->updateCustomerLifecycle($quote->customer, 'won');
        $this->convertToProject($quote, $order);
        $this->sendLifecycleEmail($quote, 'completed');
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, Quote::STATUS_COMPLETED);
        return $order;
    }

    /**
     * Automatically create a Project from a resolved/executed quote.
     * Idempotent — returns the existing project if one is already linked.
     */
    public function convertToProject(Quote $quote, ?Order $order = null): ?Project
    {
        if ($quote->project()->exists()) {
            return $quote->project;
        }

        $productName = $quote->items->first()?->product_name
            ?? ('Project from ' . ($quote->quote_number ?? 'Quote'));

        $project = Project::create([
            'customer_id' => $quote->customer_id,
            'quote_id' => $quote->id,
            'order_id' => ($order ?? $quote->order)?->id,
            'name' => $productName ?? ('Project from ' . ($quote->quote_number ?? 'Quote')),
            'location' => $quote->customer?->address ?? ($quote->shipping_address['address'] ?? null),
            'status' => 'active',
            'start_date' => now(),
            'description' => 'Project created from quote ' . ($quote->quote_number ?? ''),
        ]);

        if ($quote->customer) {
            $this->notificationService->customerNotice(
                $quote->customer,
                'Project Created',
                "A new project \"{$project->name}\" was created from your quote {$quote->quote_number}.",
                'project',
                url('/customer/projects')
            );
        }

        return $project;
    }

    public function negotiateQuote(Quote $quote, array $negotiationData): void
    {
        $oldStatus = $quote->status;
        $quote->update([
            'status' => 'draft',
            'notes' => ($quote->notes ? $quote->notes . "\n" : '') . __('frontend.public_quote.negotiation_note') . ': '
                . (isset($negotiationData['message']) ? $negotiationData['message'] : json_encode($negotiationData, JSON_UNESCAPED_UNICODE)),
        ]);

        $this->updateCustomerLifecycle($quote->customer, 'negotiating');
        $this->notificationService->quoteStatusChanged($quote, $oldStatus, 'draft');
    }

    public function convertToOrder(Quote $quote): Order
    {
        $order = Order::create([
            'quote_id' => $quote->id,
            'customer_id' => $quote->customer_id,
            'status' => 'confirmed',
            'subtotal' => $quote->subtotal,
            'discount' => $quote->discount_amount ?? 0,
            'total' => $quote->total,
            'notes' => 'Auto-converted from Quote #' . $quote->quote_number,
            'billing_address' => $quote->customer->address ?? '',
            'created_by' => $quote->created_by,
        ]);

        // only product lines: sections and notes are layout-only
        foreach ($quote->items->filter->isProductLine() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'quote_item_id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'sku' => $item->sku,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'subtotal' => $item->subtotal,
                'options' => $item->options,
                'total' => $item->subtotal,
            ]);
        }

        return $order;
    }

    public function generateQuotePdf(Quote $quote): string
    {
        return \App\Support\QuotePdf::make($quote)->output();
    }

    private function updateCustomerLifecycle(?Customer $customer, string $stage): void
    {
        if ($customer) {
            $customer->update(['lifecycle_stage' => $stage]);
        }
    }
}
