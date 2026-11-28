<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\Dashboard as W;
use Filament\Pages\Dashboard as BaseDashboard;

/** Overview of everything that needs attention (replaces the long list of widgets). */
class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        return admin_t('Dashboard');
    }

    public static function getNavigationLabel(): string
    {
        return admin_t('Dashboard');
    }

    public function getSubheading(): ?string
    {
        return admin_t('Good to see you') . ', ' . (auth()->user()?->name ?? '') . ' — ' . now()->locale(app()->getLocale())->translatedFormat('l j F Y');
    }

    public function getColumns(): int|string|array
    {
        return ['default' => 1, 'xl' => 3];
    }

    public function getWidgets(): array
    {
        return [
            W\KpiOverview::class,
            W\SalesTrendChart::class,
            W\QuoteFunnelChart::class,
            W\QuotesToFollowUp::class,
            W\CustomerActivityFeed::class,
            W\OverdueInvoices::class,
            W\UpcomingAppointments::class,
            W\TopQuoteProducts::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('newQuote')->label(admin_t('New quote'))->icon('heroicon-o-plus')
                ->url(\App\Filament\Resources\QuoteResource::getUrl('create')),
            \Filament\Actions\Action::make('reports')->label(admin_t('Reports'))->icon('heroicon-o-chart-bar-square')->color('gray')
                ->url(fn () => Reports::getUrl()),
        ];
    }
}
