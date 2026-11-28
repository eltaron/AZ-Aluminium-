<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Quote;
use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

/** The numbers that matter today: money, quotes, customers, work and support. */
class KpiOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 4;
    }

    private const OPEN_QUOTES = ['draft', 'pending', 'sent', 'viewed', 'active', 'negotiating', 'under_review'];

    private function money(float $value): string
    {
        return Number::currency($value, 'EUR');
    }

    /** Percentage change with a "+12%" style description. */
    private function trend(float $now, float $before): array
    {
        if ($before <= 0) {
            return [$now > 0 ? admin_t('New this month') : admin_t('No change'), $now > 0 ? 'heroicon-m-arrow-trending-up' : null, 'gray'];
        }
        $pct = round(($now - $before) / $before * 100);

        return [($pct >= 0 ? '+' : '') . $pct . '% ' . admin_t('vs last month'), $pct >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down', $pct >= 0 ? 'success' : 'danger'];
    }

    /** Last 6 months of a sum/count, for the small line under a number. */
    private function sparkline(callable $forMonth): array
    {
        return collect(range(5, 0))->map(fn ($i) => (float) $forMonth(now()->subMonthsNoOverflow($i)))->all();
    }

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $lastMonth = [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()];

        // invoiced this month
        $invoiced = (float) Invoice::where('issue_date', '>=', $monthStart)->sum('total');
        $invoicedBefore = (float) Invoice::whereBetween('issue_date', $lastMonth)->sum('total');
        [$invDesc, $invIcon, $invColor] = $this->trend($invoiced, $invoicedBefore);

        // quotes waiting for an answer
        $openQuotes = Quote::whereIn('status', self::OPEN_QUOTES);
        $openCount = (clone $openQuotes)->count();
        $openValue = (float) (clone $openQuotes)->sum('total');
        $expiring = Quote::whereIn('status', self::OPEN_QUOTES)->whereBetween('valid_until', [now(), now()->addDays(7)])->count();

        // conversion of the last 90 days
        $decided = Quote::where('updated_at', '>=', now()->subDays(90))->whereIn('status', ['accepted', 'completed', 'in_execution', 'under_review', 'rejected']);
        $won = (clone $decided)->where('status', '!=', 'rejected')->count();
        $decidedCount = (clone $decided)->count();
        $conversion = $decidedCount ? round($won / $decidedCount * 100) : 0;

        // money still to receive
        $unpaid = Invoice::whereNotIn('status', ['paid', 'cancelled', 'draft']);
        $outstanding = (float) (clone $unpaid)->selectRaw('COALESCE(SUM(total - COALESCE(paid_amount, 0)), 0) as balance')->value('balance');
        $overdue = (clone $unpaid)->whereDate('due_date', '<', today())->count();

        // customers
        $newCustomers = Customer::where('created_at', '>=', $monthStart)->count();
        $newBefore = Customer::whereBetween('created_at', $lastMonth)->count();
        [$custDesc, $custIcon, $custColor] = $this->trend($newCustomers, $newBefore);

        // work
        $ordersRunning = Order::whereNotIn('status', ['completed', 'cancelled', 'delivered'])->count();
        $appointmentsToday = Appointment::whereDate('scheduled_at', today())->whereNotIn('status', ['cancelled', 'completed'])->count();
        $appointmentsWeek = Appointment::whereBetween('scheduled_at', [now(), now()->endOfWeek()])->whereNotIn('status', ['cancelled', 'completed'])->count();
        $openTickets = Ticket::whereIn('status', ['open', 'in_progress'])->count();
        $urgentTickets = Ticket::whereIn('status', ['open', 'in_progress'])->whereIn('priority', ['high', 'urgent'])->count();

        $quotesUrl = \App\Filament\Resources\QuoteResource::getUrl();
        $invoicesUrl = \App\Filament\Resources\InvoiceResource::getUrl();

        return [
            Stat::make(admin_t('Invoiced this month'), $this->money($invoiced))
                ->description($invDesc)->descriptionIcon($invIcon)->color($invColor)
                ->chart($this->sparkline(fn ($m) => Invoice::whereYear('issue_date', $m->year)->whereMonth('issue_date', $m->month)->sum('total')))
                ->url($invoicesUrl),
            Stat::make(admin_t('Open quotes'), $openCount . ' · ' . $this->money($openValue))
                ->description($expiring ? $expiring . ' ' . admin_t('expire within 7 days') : admin_t('Waiting for the customer'))
                ->descriptionIcon('heroicon-m-clock')->color($expiring ? 'warning' : 'info')
                ->chart($this->sparkline(fn ($m) => Quote::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count()))
                ->url($quotesUrl),
            Stat::make(admin_t('Quote conversion'), $conversion . '%')
                ->description($won . ' / ' . $decidedCount . ' ' . admin_t('accepted in the last 90 days'))
                ->descriptionIcon('heroicon-m-check-badge')->color($conversion >= 30 ? 'success' : 'warning'),
            Stat::make(admin_t('To receive'), $this->money($outstanding))
                ->description($overdue ? $overdue . ' ' . admin_t('invoices overdue') : admin_t('Nothing overdue'))
                ->descriptionIcon($overdue ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')->color($overdue ? 'danger' : 'success')
                ->url($invoicesUrl),
            Stat::make(admin_t('New customers'), (string) $newCustomers)
                ->description($custDesc)->descriptionIcon($custIcon)->color($custColor)
                ->chart($this->sparkline(fn ($m) => Customer::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count()))
                ->url(\App\Filament\Resources\CustomerResource::getUrl('board')),
            Stat::make(admin_t('Orders in progress'), (string) $ordersRunning)
                ->description(admin_t('Not yet completed'))->descriptionIcon('heroicon-m-truck')->color('info')
                ->url(\App\Filament\Resources\OrderResource::getUrl()),
            Stat::make(admin_t('Appointments today'), (string) $appointmentsToday)
                ->description($appointmentsWeek . ' ' . admin_t('more this week'))->descriptionIcon('heroicon-m-calendar-days')->color('primary')
                ->url(\App\Filament\Resources\AppointmentResource::getUrl()),
            Stat::make(admin_t('Open tickets'), (string) $openTickets)
                ->description($urgentTickets ? $urgentTickets . ' ' . admin_t('high priority') : admin_t('No urgent tickets'))
                ->descriptionIcon('heroicon-m-lifebuoy')->color($urgentTickets ? 'danger' : 'gray')
                ->url(\App\Filament\Resources\TicketResource::getUrl()),
        ];
    }
}
