<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationKeysTest extends TestCase
{
    use RefreshDatabase;

    private array $projectDetailKeys = [
        'project_detail.breadcrumb_projects',
        'project_detail.location_not_set',
        'project_detail.view_blueprint',
        'project_detail.blueprint_title',
        'project_detail.blueprint_desc',
        'project_detail.download_documents',
        'project_detail.download_started',
        'project_detail.download_started_desc',
        'project_detail.project_progress',
        'project_detail.no_milestones',
        'project_detail.project_gallery',
        'project_detail.upload_photo',
        'project_detail.photo_uploaded',
        'project_detail.photo_uploaded_desc',
        'project_detail.no_photos',
        'project_detail.add_photos',
        'project_detail.activity_timeline',
        'project_detail.milestone_completed',
        'project_detail.project_started',
        'project_detail.project_created',
        'project_detail.project_team',
        'project_detail.lead',
        'project_detail.unassigned',
        'project_detail.not_assigned',
        'project_detail.client',
        'project_detail.contact_team',
        'project_detail.contact_team_title',
        'project_detail.contact_team_desc',
        'project_detail.message_sent',
        'project_detail.quick_actions',
        'project_detail.reschedule_installation',
        'project_detail.reschedule_title',
        'project_detail.reschedule_desc',
        'project_detail.view_contract',
        'project_detail.view_contract_title',
        'project_detail.view_contract_desc',
        'project_detail.payment_history',
        'project_detail.payment_history_title',
        'project_detail.payment_history_desc',
        'project_detail.report_issue',
        'project_detail.next_milestone',
        'project_detail.all_complete',
        'project_detail.confirm_appointment',
        'project_detail.appointment_confirmed',
        'project_detail.appointment_confirmed_desc',
        'project_detail.order_section',
        'project_detail.no_order',
        'project_detail.order_number',
        'project_detail.order_status',
        'project_detail.order_date',
        'project_detail.order_total',
        'project_detail.order_paid',
        'project_detail.order_due',
        'project_detail.order_items',
        'project_detail.appointments_section',
        'project_detail.no_appointments',
        'project_detail.appointment_type',
        'project_detail.appointment_status',
        'project_detail.appointment_date',
        'project_detail.appointment_location',
        'project_detail.appointment_notes',
        'project_detail.title',
        'project_detail.project_stages',
        'project_detail.stage_quote_submitted',
        'project_detail.stage_quote_submitted_desc',
        'project_detail.stage_quote_approved',
        'project_detail.stage_quote_approved_desc',
        'project_detail.no_work_stages',
        'project_detail.no_work_stages_desc',
        'project_detail.project_photos',
        'project_detail.photo',
        'project_detail.quote_details',
        'project_detail.invoices',
    ];

    private array $projectStatusKeys = [
        'project_status.active',
        'project_status.completed',
    ];

    private array $quoteKeys = [
        'quotes.title',
        'quotes.subtitle',
        'quotes.total',
        'quotes.pending',
        'quotes.accepted',
        'quotes.negotiating',
        'quotes.search_placeholder',
        'quotes.all',
        'quotes.rejected',
        'quotes.no_quotes',
        'quotes.no_quotes_desc',
        'quotes.issued',
        'quotes.valid_until',
        'quotes.discount_applied',
        'quotes.accept',
        'quotes.view',
        'quotes.item',
        'quotes.qty',
        'quotes.price',
        'quotes.discount',
        'quotes.close',
        'quotes.accept_quote_button',
        'quotes.approve_title',
        'quotes.approve_desc',
    ];

    private array $orderKeys = [
        'orders.qty',
        'orders.contact_support',
    ];

    private array $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];

    private function resolveKey(string $lang, string $key): mixed
    {
        $file = base_path("lang/{$lang}/frontend.php");
        $data = include $file;
        $parts = explode('.', $key);
        $cur = $data;
        foreach ($parts as $part) {
            if (!is_array($cur) || !array_key_exists($part, $cur)) {
                return null;
            }
            $cur = $cur[$part];
        }
        return $cur;
    }

    public function test_project_detail_keys_resolve_for_all_locales(): void
    {
        $missing = [];
        foreach ($this->locales as $locale) {
            foreach ($this->projectDetailKeys as $key) {
                $fullKey = "customer.{$key}";
                $value = $this->resolveKey($locale, $fullKey);
                if ($value === null || (is_string($value) && trim($value) === '')) {
                    $missing[] = "{$locale}: {$fullKey}";
                }
            }
        }
        $this->assertEmpty($missing, "Missing/empty translation keys:\n" . implode("\n", $missing));
    }

    public function test_project_status_keys_resolve_for_all_locales(): void
    {
        $missing = [];
        foreach ($this->locales as $locale) {
            foreach ($this->projectStatusKeys as $key) {
                $fullKey = "customer.{$key}";
                $value = $this->resolveKey($locale, $fullKey);
                if ($value === null || (is_string($value) && trim($value) === '')) {
                    $missing[] = "{$locale}: {$fullKey}";
                }
            }
        }
        $this->assertEmpty($missing, "Missing/empty translation keys:\n" . implode("\n", $missing));
    }

    public function test_quote_keys_resolve_for_all_locales(): void
    {
        $missing = [];
        foreach ($this->locales as $locale) {
            foreach ($this->quoteKeys as $key) {
                $fullKey = "customer.{$key}";
                $value = $this->resolveKey($locale, $fullKey);
                if ($value === null || (is_string($value) && trim($value) === '')) {
                    $missing[] = "{$locale}: {$fullKey}";
                }
            }
        }
        $this->assertEmpty($missing, "Missing/empty translation keys:\n" . implode("\n", $missing));
    }

    public function test_order_keys_resolve_for_all_locales(): void
    {
        $missing = [];
        foreach ($this->locales as $locale) {
            foreach ($this->orderKeys as $key) {
                $fullKey = "customer.{$key}";
                $value = $this->resolveKey($locale, $fullKey);
                if ($value === null || (is_string($value) && trim($value) === '')) {
                    $missing[] = "{$locale}: {$fullKey}";
                }
            }
        }
        $this->assertEmpty($missing, "Missing/empty translation keys:\n" . implode("\n", $missing));
    }

    public function test_quote_status_keys_resolve_for_all_locales(): void
    {
        $keys = [
            'quote_status.status_pending',
            'quote_status.status_active',
            'quote_status.status_under_review',
            'quote_status.status_in_execution',
        ];
        $missing = [];
        foreach ($this->locales as $locale) {
            foreach ($keys as $key) {
                $value = $this->resolveKey($locale, $key);
                if ($value === null || (is_string($value) && trim($value) === '')) {
                    $missing[] = "{$locale}: {$key}";
                }
            }
        }
        $this->assertEmpty($missing, "Missing/empty translation keys:\n" . implode("\n", $missing));
    }
}
