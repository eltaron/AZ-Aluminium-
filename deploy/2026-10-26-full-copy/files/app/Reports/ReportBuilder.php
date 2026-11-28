<?php

namespace App\Reports;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\CustomerEvent;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Ticket;
use App\Support\EmailTemplates;
use Carbon\Carbon;

/**
 * Builds the advanced reports in any language. Output (used by the screen, the PDF and Excel):
 *   ['title', 'period', 'columns' => [key => [label, type]], 'rows' => [[key => value]], 'totals' => [key => value], 'summary' => [label => value]]
 * Column types: text, money, number, percent, date.
 */
class ReportBuilder
{
    /** report key => [English name, statuses that can be filtered] */
    public const REPORTS = [
        'sales_summary' => ['Sales summary per month', []],
        'quotes' => ['Quotes', ['draft', 'pending', 'sent', 'viewed', 'active', 'negotiating', 'under_review', 'accepted', 'in_execution', 'completed', 'rejected', 'expired', 'cancelled']],
        'orders' => ['Orders', ['pending', 'confirmed', 'processing', 'in_production', 'shipped', 'installing', 'installed', 'completed', 'cancelled']],
        'invoices' => ['Invoices and payments', ['draft', 'pending', 'sent', 'partial', 'paid', 'overdue', 'cancelled']],
        'customers' => ['Customers', ['lead', 'active', 'inactive']],
        'products' => ['Quote products performance', []],
        'activity' => ['Customer activity', []],
        'appointments' => ['Appointments', ['requested', 'scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show']],
        'tickets' => ['Support tickets', ['open', 'in_progress', 'resolved', 'closed']],
    ];

    public function __construct(
        private string $report,
        private Carbon $from,
        private Carbon $to,
        private array $statuses = [],
        private string $locale = 'nl',
    ) {
        $this->from = $from->copy()->startOfDay();
        $this->to = $to->copy()->endOfDay();
    }

    public static function name(string $report): string
    {
        return admin_t(self::REPORTS[$report][0] ?? $report);
    }

    public function build(): array
    {
        return EmailTemplates::inLocale($this->locale, function () {
            $data = match ($this->report) {
                'sales_summary' => $this->salesSummary(),
                'quotes' => $this->quotes(),
                'orders' => $this->orders(),
                'invoices' => $this->invoices(),
                'customers' => $this->customers(),
                'products' => $this->products(),
                'activity' => $this->activity(),
                'appointments' => $this->appointments(),
                'tickets' => $this->tickets(),
                default => ['columns' => [], 'rows' => []],
            };
            $columns = collect($data['columns'])->map(fn ($c) => [admin_t($c[0]), $c[1]])->all();

            // translated columns replace the English ones from the report method
            return array_merge($data, [
                'title' => self::name($this->report),
                'period' => $this->from->locale($this->locale)->translatedFormat('j F Y') . ' – ' . $this->to->locale($this->locale)->translatedFormat('j F Y'),
                'generated' => now()->locale($this->locale)->translatedFormat('j F Y, H:i'),
                'columns' => $columns,
                'totals' => $data['totals'] ?? [],
                'summary' => $data['summary'] ?? [],
                'locale' => $this->locale,
                'rtl' => $this->locale === 'ar',
            ]);
        });
    }

    // ─── helpers ──────────────────────────────────────────────────────

    private function name_(?Customer $customer): string
    {
        return $customer ? ($customer->contact_name ?: ($customer->company_name ?: $customer->email)) : '—';
    }

    private function date($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d-m-Y') : null;
    }

    private function money($value): string
    {
        return EmailTemplates::money($value);
    }

    private function filterStatus($query, string $column = 'status')
    {
        return $this->statuses ? $query->whereIn($column, $this->statuses) : $query;
    }

    private function sum(array $rows, string $key): float
    {
        return round(array_sum(array_map(fn ($r) => (float) ($r[$key] ?? 0), $rows)), 2);
    }

    // ─── reports ──────────────────────────────────────────────────────

    private function salesSummary(): array
    {
        $rows = [];
        $month = $this->from->copy()->startOfMonth();
        while ($month <= $this->to) {
            $start = $month->copy()->max($this->from);
            $end = $month->copy()->endOfMonth()->min($this->to);
            $quotes = Quote::whereBetween('created_at', [$start, $end]);
            $won = Quote::whereBetween('accepted_at', [$start, $end])->whereIn('status', ['accepted', 'in_execution', 'under_review', 'completed']);
            $decided = Quote::whereBetween('updated_at', [$start, $end])->whereIn('status', ['accepted', 'in_execution', 'under_review', 'completed', 'rejected']);
            $decidedCount = (clone $decided)->count();
            $wonCount = (clone $decided)->where('status', '!=', 'rejected')->count();
            $rows[] = [
                'month' => $month->locale($this->locale)->translatedFormat('F Y'),
                'quotes' => (clone $quotes)->count(),
                'quoted' => round((float) (clone $quotes)->sum('total'), 2),
                'won_count' => (clone $won)->count(),
                'won' => round((float) (clone $won)->sum('total'), 2),
                'conversion' => $decidedCount ? round($wonCount / $decidedCount * 100, 1) : 0,
                'invoiced' => round((float) Invoice::whereBetween('issue_date', [$start, $end])->sum('total'), 2),
                'paid' => round((float) \App\Models\Payment::whereBetween('paid_at', [$start, $end])->where('status', 'paid')->sum('amount'), 2),
            ];
            $month->addMonthNoOverflow();
        }

        return [
            'columns' => [
                'month' => ['Month', 'text'], 'quotes' => ['Quotes', 'number'], 'quoted' => ['Quoted', 'money'], 'won_count' => ['Won', 'number'],
                'won' => ['Won amount', 'money'], 'conversion' => ['Conversion', 'percent'], 'invoiced' => ['Invoiced', 'money'], 'paid' => ['Received', 'money'],
            ],
            'rows' => $rows,
            'totals' => ['month' => admin_t('Total'), 'quotes' => $this->sum($rows, 'quotes'), 'quoted' => $this->sum($rows, 'quoted'), 'won_count' => $this->sum($rows, 'won_count'),
                'won' => $this->sum($rows, 'won'), 'invoiced' => $this->sum($rows, 'invoiced'), 'paid' => $this->sum($rows, 'paid')],
            'summary' => [
                admin_t('Quoted') => $this->money($this->sum($rows, 'quoted')),
                admin_t('Won amount') => $this->money($this->sum($rows, 'won')),
                admin_t('Invoiced') => $this->money($this->sum($rows, 'invoiced')),
                admin_t('Received') => $this->money($this->sum($rows, 'paid')),
            ],
        ];
    }

    private function quotes(): array
    {
        $rows = $this->filterStatus(Quote::with('customer')->whereBetween('created_at', [$this->from, $this->to]))->orderBy('created_at')->get()
            ->map(fn (Quote $q) => [
                'number' => $q->quote_number, 'date' => $this->date($q->quote_date ?? $q->created_at), 'customer' => $this->name_($q->customer),
                'status' => EmailTemplates::status($q->status), 'valid_until' => $this->date($q->valid_until),
                'subtotal' => (float) $q->subtotal, 'vat' => (float) $q->tax_amount, 'total' => (float) $q->total,
            ])->all();
        $won = collect($rows)->filter(fn ($r) => in_array($r['status'], array_map([EmailTemplates::class, 'status'], ['accepted', 'in_execution', 'under_review', 'completed']), true));

        return [
            'columns' => ['number' => ['Quote', 'text'], 'date' => ['Date', 'date'], 'customer' => ['Customer', 'text'], 'status' => ['Status', 'text'],
                'valid_until' => ['Valid until', 'date'], 'subtotal' => ['Subtotal', 'money'], 'vat' => ['VAT', 'money'], 'total' => ['Total', 'money']],
            'rows' => $rows,
            'totals' => ['number' => admin_t('Total'), 'subtotal' => $this->sum($rows, 'subtotal'), 'vat' => $this->sum($rows, 'vat'), 'total' => $this->sum($rows, 'total')],
            'summary' => [admin_t('Quotes') => count($rows), admin_t('Total') => $this->money($this->sum($rows, 'total')), admin_t('Won amount') => $this->money($won->sum('total'))],
        ];
    }

    private function orders(): array
    {
        $rows = $this->filterStatus(Order::with('customer')->whereBetween('created_at', [$this->from, $this->to]))->orderBy('created_at')->get()
            ->map(fn (Order $o) => [
                'number' => $o->order_number, 'date' => $this->date($o->created_at), 'customer' => $this->name_($o->customer),
                'status' => EmailTemplates::status($o->status), 'installation' => $this->date($o->installation_date),
                'total' => (float) $o->total, 'paid' => (float) $o->paid_amount, 'open' => round((float) $o->total - (float) $o->paid_amount, 2),
            ])->all();

        return [
            'columns' => ['number' => ['Order', 'text'], 'date' => ['Date', 'date'], 'customer' => ['Customer', 'text'], 'status' => ['Status', 'text'],
                'installation' => ['Installation date', 'date'], 'total' => ['Total', 'money'], 'paid' => ['Paid', 'money'], 'open' => ['To receive', 'money']],
            'rows' => $rows,
            'totals' => ['number' => admin_t('Total'), 'total' => $this->sum($rows, 'total'), 'paid' => $this->sum($rows, 'paid'), 'open' => $this->sum($rows, 'open')],
            'summary' => [admin_t('Orders') => count($rows), admin_t('Total') => $this->money($this->sum($rows, 'total')), admin_t('To receive') => $this->money($this->sum($rows, 'open'))],
        ];
    }

    private function invoices(): array
    {
        $rows = $this->filterStatus(Invoice::with('customer')->whereBetween('issue_date', [$this->from, $this->to]))->orderBy('issue_date')->get()
            ->map(fn (Invoice $i) => [
                'number' => $i->invoice_number, 'issue_date' => $this->date($i->issue_date), 'due_date' => $this->date($i->due_date),
                'customer' => $this->name_($i->customer), 'status' => EmailTemplates::status($i->status),
                'total' => (float) $i->total, 'paid' => (float) $i->paid_amount, 'balance' => round((float) $i->total - (float) $i->paid_amount, 2),
                'overdue' => $i->status !== 'paid' && $i->due_date && $i->due_date->isPast(),
            ])->all();
        $overdue = collect($rows)->where('overdue', true);
        $rows = array_map(function ($r) { unset($r['overdue']); return $r; }, $rows);

        return [
            'columns' => ['number' => ['Invoice', 'text'], 'issue_date' => ['Issue date', 'date'], 'due_date' => ['Due date', 'date'], 'customer' => ['Customer', 'text'],
                'status' => ['Status', 'text'], 'total' => ['Total', 'money'], 'paid' => ['Paid', 'money'], 'balance' => ['To receive', 'money']],
            'rows' => $rows,
            'totals' => ['number' => admin_t('Total'), 'total' => $this->sum($rows, 'total'), 'paid' => $this->sum($rows, 'paid'), 'balance' => $this->sum($rows, 'balance')],
            'summary' => [admin_t('Invoiced') => $this->money($this->sum($rows, 'total')), admin_t('Paid') => $this->money($this->sum($rows, 'paid')),
                admin_t('To receive') => $this->money($this->sum($rows, 'balance')), admin_t('Overdue') => $overdue->count() . ' · ' . $this->money($overdue->sum('balance'))],
        ];
    }

    private function customers(): array
    {
        $rows = $this->filterStatus(Customer::withCount('quotes')->withSum('quotes', 'total')->withSum('orders', 'total')
            ->whereBetween('created_at', [$this->from, $this->to]))->orderBy('created_at')->get()
            ->map(fn (Customer $c) => [
                'name' => $c->contact_name ?: '—', 'company' => $c->company_name, 'email' => $c->email, 'phone' => $c->mobile ?: $c->phone,
                'city' => $c->city, 'stage' => \App\Support\CustomerLifecycle::stageLabelFor($c->lifecycle_stage ?? '') ?: ($c->lifecycle_stage ?? ''),
                'created' => $this->date($c->created_at), 'quotes' => (int) $c->quotes_count, 'quoted' => (float) $c->quotes_sum_total, 'ordered' => (float) $c->orders_sum_total,
            ])->all();

        return [
            'columns' => ['name' => ['Customer', 'text'], 'company' => ['Company', 'text'], 'email' => ['Email', 'text'], 'phone' => ['Phone', 'text'],
                'city' => ['City', 'text'], 'stage' => ['Stage', 'text'], 'created' => ['Since', 'date'], 'quotes' => ['Quotes', 'number'],
                'quoted' => ['Quoted', 'money'], 'ordered' => ['Ordered', 'money']],
            'rows' => $rows,
            'totals' => ['name' => admin_t('Total'), 'quotes' => $this->sum($rows, 'quotes'), 'quoted' => $this->sum($rows, 'quoted'), 'ordered' => $this->sum($rows, 'ordered')],
            'summary' => [admin_t('New customers') => count($rows), admin_t('Quoted') => $this->money($this->sum($rows, 'quoted')), admin_t('Ordered') => $this->money($this->sum($rows, 'ordered'))],
        ];
    }

    private function products(): array
    {
        $won = ['accepted', 'in_execution', 'under_review', 'completed'];
        $rows = QuoteItem::query()
            ->join('quotes', 'quotes.id', '=', 'quote_items.quote_id')
            ->whereNull('quotes.deleted_at')
            ->whereBetween('quotes.created_at', [$this->from, $this->to])
            ->where(fn ($q) => $q->whereNull('quote_items.display_type')->orWhere('quote_items.display_type', 'product'))
            ->selectRaw('quote_items.product_name, COUNT(DISTINCT quote_items.quote_id) as quotes, SUM(quote_items.quantity) as quantity, SUM(quote_items.subtotal) as amount, '
                . 'SUM(CASE WHEN quotes.status IN (\'' . implode("','", $won) . '\') THEN quote_items.subtotal ELSE 0 END) as won')
            ->groupBy('quote_items.product_name')
            ->orderByDesc('amount')
            ->get()
            ->map(fn ($r) => [
                'product' => $r->product_name ?: '—', 'quotes' => (int) $r->quotes, 'quantity' => round((float) $r->quantity, 2),
                'amount' => round((float) $r->amount, 2), 'won' => round((float) $r->won, 2),
                'share' => (float) $r->amount > 0 ? round((float) $r->won / (float) $r->amount * 100, 1) : 0,
            ])->all();

        return [
            'columns' => ['product' => ['Product', 'text'], 'quotes' => ['Quotes', 'number'], 'quantity' => ['Quantity', 'number'],
                'amount' => ['Quoted', 'money'], 'won' => ['Won amount', 'money'], 'share' => ['Conversion', 'percent']],
            'rows' => $rows,
            'totals' => ['product' => admin_t('Total'), 'quotes' => $this->sum($rows, 'quotes'), 'amount' => $this->sum($rows, 'amount'), 'won' => $this->sum($rows, 'won')],
            'summary' => [admin_t('Products') => count($rows), admin_t('Quoted') => $this->money($this->sum($rows, 'amount')), admin_t('Won amount') => $this->money($this->sum($rows, 'won'))],
        ];
    }

    private function activity(): array
    {
        $events = CustomerEvent::with('customer')->whereBetween('created_at', [$this->from, $this->to])->orderBy('created_at')->get();
        $rows = $events->map(fn (CustomerEvent $e) => [
            'date' => $e->created_at?->format('d-m-Y H:i'), 'event' => $e->title(), 'customer' => $e->data['name'] ?? $this->name_($e->customer), 'details' => $e->text(),
        ])->all();

        return [
            'columns' => ['date' => ['Date', 'text'], 'event' => ['Step', 'text'], 'customer' => ['Customer', 'text'], 'details' => ['Details', 'text']],
            'rows' => $rows,
            'summary' => $events->groupBy('event')->mapWithKeys(fn ($group, $event) => [$group->first()->title() => $group->count()])->all(),
        ];
    }

    private function appointments(): array
    {
        $rows = $this->filterStatus(Appointment::with(['customer', 'assignedTo'])->whereBetween('scheduled_at', [$this->from, $this->to]))->orderBy('scheduled_at')->get()
            ->map(fn (Appointment $a) => [
                'date' => $a->scheduled_at?->format('d-m-Y H:i'), 'type' => EmailTemplates::appointmentType($a->type), 'customer' => $this->name_($a->customer),
                'location' => $a->location, 'status' => EmailTemplates::status($a->status), 'assigned' => $a->assignedTo?->name,
            ])->all();

        return [
            'columns' => ['date' => ['Date', 'text'], 'type' => ['Type', 'text'], 'customer' => ['Customer', 'text'], 'location' => ['Location', 'text'],
                'status' => ['Status', 'text'], 'assigned' => ['Assigned to', 'text']],
            'rows' => $rows,
            'summary' => [admin_t('Appointments') => count($rows)] + collect($rows)->countBy('status')->all(),
        ];
    }

    private function tickets(): array
    {
        $rows = $this->filterStatus(Ticket::with('customer')->whereBetween('created_at', [$this->from, $this->to]))->orderBy('created_at')->get()
            ->map(fn (Ticket $t) => [
                'number' => $t->ticket_number, 'date' => $this->date($t->created_at), 'subject' => $t->subject, 'customer' => $this->name_($t->customer),
                'priority' => EmailTemplates::status($t->priority), 'status' => EmailTemplates::status($t->status),
                'resolved' => $this->date($t->resolved_at ?? $t->closed_at),
                'days' => ($t->resolved_at ?? $t->closed_at) ? round($t->created_at->diffInHours($t->resolved_at ?? $t->closed_at) / 24, 1) : null,
            ])->all();
        $solved = collect($rows)->whereNotNull('days');

        return [
            'columns' => ['number' => ['Ticket', 'text'], 'date' => ['Date', 'date'], 'subject' => ['Subject', 'text'], 'customer' => ['Customer', 'text'],
                'priority' => ['Priority', 'text'], 'status' => ['Status', 'text'], 'resolved' => ['Resolved', 'date'], 'days' => ['Days to resolve', 'number']],
            'rows' => $rows,
            'summary' => [admin_t('Tickets') => count($rows), admin_t('Resolved') => $solved->count(), admin_t('Average days to resolve') => $solved->count() ? round($solved->avg('days'), 1) : '—'],
        ];
    }
}
