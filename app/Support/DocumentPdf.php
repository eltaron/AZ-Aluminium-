<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Quote;
use App\Models\QuoteItem;

/**
 * Prints a sales order or an invoice with the quotation layout, so the Print dialog offers the same
 * language and section choices (product details, images, columns, ...).
 */
class DocumentPdf
{
    /** Parts of the printout that can be switched on or off (key => English label for the admin). */
    public static function sections(string $kind): array
    {
        $sections = [];
        foreach (QuotePdf::SECTIONS as $key => $label) {
            $sections[$key] = match ($key) {
                'meta' => $kind === 'invoice' ? 'Invoice date, due date and order reference' : 'Order date, installation date and salesperson',
                'notes' => $kind === 'invoice' ? 'Invoice notes' : 'Order notes',
                default => $label,
            };
            if ($key === 'totals' && $kind === 'invoice') {
                $sections['payments'] = 'Amount paid and amount due';
            }
        }

        return $sections;
    }

    public static function defaultSections(string $kind): array
    {
        return array_values(array_diff(array_keys(static::sections($kind)), QuotePdf::DEFAULT_OFF));
    }

    public static function kind(Order|Invoice $document): string
    {
        return $document instanceof Invoice ? 'invoice' : 'order';
    }

    /** Language of the printout: the one asked for, else the customer's, else the order's, else Dutch. */
    public static function locale(Order|Invoice $document, ?string $locale = null): string
    {
        $order = $document instanceof Invoice ? $document->order : $document;
        foreach ([$locale, $document->customer?->language, $order?->language, app()->getLocale()] as $candidate) {
            if (in_array($candidate, QuotePdf::LOCALES, true)) {
                return $candidate;
            }
        }

        return 'nl';
    }

    /** @param array<int, string>|null $sections keys of sections() to show (null = the defaults) */
    public static function make(Order|Invoice $document, ?string $locale = null, ?array $sections = null): \Barryvdh\DomPDF\PDF
    {
        $kind = static::kind($document);
        $locale = static::locale($document, $locale);
        [$quote, $doc] = $kind === 'invoice' ? static::fromInvoice($document, $locale) : static::fromOrder($document, $locale);
        $doc['sections'] = static::sections($kind);
        $doc['default'] = static::defaultSections($kind);

        return QuotePdf::make($quote, $locale, $sections, $doc);
    }

    public static function filename(Order|Invoice $document): string
    {
        return $document instanceof Invoice
            ? 'Invoice - ' . $document->invoice_number . '.pdf'
            : 'Sales Order - ' . $document->order_number . '.pdf';
    }

    /** @return array{0: Quote, 1: array<string, mixed>} */
    private static function fromOrder(Order $order, string $locale): array
    {
        $order->loadMissing(['items.quoteItem', 'customer', 'assignedTo', 'quote.items', 'quote.createdBy']);
        $source = $order->quote;

        $quote = static::printQuote($order, $source, static::orderLines($order), $order->billing_address ?: $order->shipping_address);
        $quote->forceFill(['coupon_discount' => (float) $order->coupon_discount]);
        $salesperson = $source?->createdBy ?? $order->assignedTo;

        $meta = [
            ['order_date', $order->created_at?->format('d/m/Y')],
            $order->installation_date ? ['installation_date', $order->installation_date->format('d/m/Y')] : null,
            $source ? ['source', $source->quote_number] : null,
            ['salesperson', $salesperson ? ($salesperson->getTranslation('name', $locale) ?: $salesperson->name) : '—'],
        ];

        return [$quote, [
            'title' => 'sales_order',
            'number' => $order->order_number,
            'meta' => array_values(array_filter($meta)),
            'notes' => $order->getTranslation('notes', $locale),
            'payment_terms' => $order->payment_terms ?: $source?->payment_terms,
        ]];
    }

    /** @return array{0: Quote, 1: array<string, mixed>} */
    private static function fromInvoice(Invoice $invoice, string $locale): array
    {
        $invoice->loadMissing(['items', 'customer', 'order.items.quoteItem', 'order.quote.items', 'order.quote.createdBy']);
        $order = $invoice->order;
        $source = $order?->quote;

        // invoice lines are copied from the order lines in the same order: take name and product from them
        $orderLines = $order ? static::orderLines($order)->filter->isProductLine()->values() : collect();
        $invoiceItems = $invoice->items->values();
        $matches = $orderLines->count() === $invoiceItems->count();

        $lines = $invoiceItems->map(function (InvoiceItem $item, int $i) use ($invoice, $matches, $orderLines) {
            $line = $matches ? clone $orderLines[$i] : static::freeLine((string) $item->description);
            $quantity = (float) $item->quantity;
            $price = (float) $item->unit_price;
            $line->forceFill([
                'id' => $i + 1,
                'sort_order' => $i + 1,
                'quantity' => $quantity,
                'unit_price' => $price,
                'discount_percent' => static::discountFor($quantity, $price, $item->total),
                'tax_rate' => (float) $invoice->tax_rate,
                'options' => $item->options ?? $line->options,
            ]);

            return $line;
        });

        $quote = static::printQuote($invoice, $source, $lines, $order?->billing_address ?: $order?->shipping_address);

        $money = fn ($v) => number_format((float) $v, 2, ',', '.') . ' €';
        $totals = null;
        if ($invoice->subtotal !== null && $invoice->total !== null) {
            $totals = [['untaxed', $money($invoice->subtotal), false]];
            if ((float) $invoice->discount > 0) {
                $totals[] = ['discount_total', '- ' . $money($invoice->discount), false];
            }
            if ((float) $invoice->tax_amount > 0) {
                $totals[] = [['vat', ' ' . (float) $invoice->tax_rate . '%'], $money($invoice->tax_amount), false];
            }
            $totals[] = ['total', $money($invoice->total), true];
        }

        $meta = [
            ['invoice_date', ($invoice->issue_date ?? $invoice->created_at)?->format('d/m/Y')],
            ['due_date', $invoice->due_date?->format('d/m/Y') ?? '—'],
            $order ? ['source', $order->order_number] : null,
        ];

        return [$quote, [
            'title' => 'invoice',
            'number' => $invoice->invoice_number,
            'meta' => array_values(array_filter($meta)),
            'totals' => $totals,
            'payments' => [
                ['paid', $money($invoice->paid_amount), false],
                ['amount_due', $money($invoice->remainingAmount()), true],
            ],
            'notes' => $invoice->getTranslation('notes', $locale),
            'payment_terms' => $order?->payment_terms ?: $source?->payment_terms,
        ]];
    }

    /**
     * The order lines as quotation lines: in the order of the quote they came from (with its sections
     * and notes), then the lines added to the order afterwards.
     *
     * @return \Illuminate\Support\Collection<int, QuoteItem>
     */
    private static function orderLines(Order $order): \Illuminate\Support\Collection
    {
        $lines = collect();
        $used = [];
        if ($order->quote) {
            foreach ($order->quote->items->sortBy([['sort_order', 'asc'], ['id', 'asc']]) as $quoteItem) {
                if (! $quoteItem->isProductLine()) {
                    $lines->push($quoteItem->replicate());
                    continue;
                }
                $orderItem = $order->items->firstWhere('quote_item_id', $quoteItem->id);
                if ($orderItem) {
                    $lines->push(static::orderLine($orderItem, $quoteItem));
                    $used[] = $orderItem->id;
                }
            }
        }
        foreach ($order->items->whereNotIn('id', $used) as $orderItem) {
            $lines->push(static::orderLine($orderItem, $orderItem->quoteItem));
        }

        return $lines->values()->each(fn (QuoteItem $line, int $i) => $line->forceFill(['id' => $i + 1, 'sort_order' => $i + 1]));
    }

    private static function orderLine(OrderItem $item, ?QuoteItem $quoteItem): QuoteItem
    {
        $line = $item->product_name ? new QuoteItem() : static::freeLine((string) $item->description);
        $quantity = (float) $item->quantity;
        $price = (float) $item->unit_price;

        return $line->forceFill(array_filter([
            'display_type' => QuoteItem::TYPE_PRODUCT,
            'configurator_group_id' => $quoteItem?->configurator_group_id,
            'product_id' => $item->product_id,
            'product_name' => $item->product_name ?: ($line->product_name ?: $quoteItem?->product_name),
            'description' => $item->product_name ? ($item->description ?? $quoteItem?->description) : $line->description,
            'unit' => $quoteItem?->unit,
            'options' => $item->options ?? $quoteItem?->options,
        ], fn ($v) => $v !== null) + [
            'quantity' => $quantity,
            'unit_price' => $price,
            'discount_percent' => static::discountFor($quantity, $price, $item->subtotal),
            // converted orders store the default 21%: the quotation line holds the real rate
            'tax_rate' => (float) ($quoteItem ? $quoteItem->tax_rate : $item->tax_rate),
        ]);
    }

    /** A line known only by its text: the first line is the name, the rest the description. */
    private static function freeLine(string $text): QuoteItem
    {
        $parts = preg_split('/\r\n|\r|\n/', trim($text), 2);

        return (new QuoteItem())->forceFill([
            'display_type' => QuoteItem::TYPE_PRODUCT,
            'product_name' => $parts[0] ?? '',
            'description' => $parts[1] ?? '',
        ]);
    }

    /** Line discount that makes quantity × price come to the stored line amount. */
    private static function discountFor(float $quantity, float $price, mixed $amount): float
    {
        $gross = $quantity * $price;
        // no stored amount (older orders keep 0): no discount
        if ($amount === null || (float) $amount <= 0 || $gross <= 0 || (float) $amount >= $gross) {
            return 0.0;
        }

        return round((1 - (float) $amount / $gross) * 100, 4);
    }

    /** An unsaved quotation holding the lines, customer and address to print. */
    private static function printQuote(Order|Invoice $document, ?Quote $source, \Illuminate\Support\Collection $lines, mixed $address): Quote
    {
        if (is_array($address)) {
            $address = collect($address)->flatten()->filter(fn ($v) => is_scalar($v) && filled($v))->implode("\n");
        }

        $quote = (new Quote())->forceFill([
            'customer_id' => $document->customer_id,
            'invoice_address' => filled($address) ? (string) $address : $source?->invoice_address,
            'configurator_data' => $source?->configurator_data,
            'coupon_discount' => 0,
        ]);
        $quote->setRelation('customer', $document->customer);
        $quote->setRelation('createdBy', $source?->createdBy);
        $quote->setRelation('items', \Illuminate\Database\Eloquent\Collection::make($lines->all()));
        $lines->each(fn (QuoteItem $line) => $line->setRelation('quote', $quote));

        return $quote;
    }
}
