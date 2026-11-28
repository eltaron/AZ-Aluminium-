<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use App\Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use CraftForge\FilamentLanguageSwitcher\FilamentLanguageSwitcherPlugin;
use App\Filament\Plugins\AdminLocalePlugin;
use App\Filament\Resources\CustomerResource;
use App\Http\Middleware\AdminSetLocale;
use App\Filament\Widgets\MainDashboardStatsOverview;
use App\Filament\Widgets\RecentOrdersTable;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\OrdersChart;
use App\Filament\Widgets\OrderStatsOverview;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\QuoteStatsOverview;
use App\Filament\Widgets\QuoteStatusChart;
use App\Filament\Widgets\InvoiceStatsOverview;
use App\Filament\Widgets\InvoiceStatusChart;
use App\Filament\Widgets\CustomerStatsOverview;
use App\Filament\Widgets\CustomerLifecycleChart;
use App\Filament\Widgets\CustomersPerMonthChart;
use App\Filament\Widgets\ProductStatsOverview;
use App\Filament\Widgets\ProductsByCategoryChart;
use App\Filament\Widgets\ProductReviewStatsOverview;
use App\Filament\Widgets\CategoryStatsOverview;
use App\Filament\Widgets\ProjectStatsOverview;
use App\Filament\Widgets\ProjectStatusChart;
use App\Filament\Widgets\TicketStatsOverview;
use App\Filament\Widgets\TicketStatusChart;
use App\Filament\Widgets\ConversationStatsOverview;
use App\Filament\Widgets\ContactMessageStatsOverview;
use App\Filament\Widgets\AppointmentStatsOverview;
use App\Filament\Widgets\AppointmentsCalendarWidget;
use App\Filament\Widgets\UserStatsOverview;
use App\Filament\Widgets\RoleStatsOverview;
use App\Filament\Widgets\TeamMemberStatsOverview;
use App\Filament\Widgets\SupplierStatsOverview;
use App\Filament\Widgets\MeasurementStatsOverview;
use App\Filament\Widgets\ServiceStatsOverview;
use App\Filament\Widgets\TestimonialStatsOverview;
use App\Filament\Widgets\WarrantyClaimStatsOverview;
use App\Filament\Widgets\CouponStatsOverview;
use App\Filament\Widgets\NewsletterSubscriberStatsOverview;
use App\Filament\Widgets\PageStatsOverview;
use App\Filament\Widgets\FaqStatsOverview;
use App\Filament\Widgets\GalleryItemStatsOverview;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName(fn () => \App\Models\Setting::getLocale('general', 'site_name', 'AZ Aluminium'))
            ->brandLogo(asset('front/images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('front/images/favicon.png'))
            ->login()
            ->profile()
            ->colors([
                'primary' => Color::hex('#1b405e'),
                'warning' => Color::hex('#f97316'),
                'danger' => Color::hex('#a53d00'),
            ])
            ->font('Poppins')
            // ->spa() disabled — causes CSRF "page expired" loop with language switcher
            ->sidebarFullyCollapsibleOnDesktop()
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            // labels are resolved per request, in the admin's language (resources use the same admin_t() names)
            ->navigationGroups(collect(['Products', 'Sales', 'Customers', 'Communication', 'Support', 'Projects', 'Suppliers & technicians', 'Content', 'System'])
                ->map(fn (string $group) => \Filament\Navigation\NavigationGroup::make()->label(fn () => admin_t($group)))
                ->all())
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->navigationItems([
                NavigationItem::make('CRM')
                    ->url(fn (): string => CustomerResource::getUrl('board'))
                    ->icon('heroicon-o-view-columns')
                    ->group(fn () => admin_t('Customers'))
                    ->sort(0)
                    ->badge(fn (): ?string => \App\Models\Customer::count() ?: null)
                    ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.customers.board')),
            ])
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                // dashboard (see App\Filament\Pages\Dashboard::getWidgets)
                \App\Filament\Widgets\Dashboard\KpiOverview::class,
                \App\Filament\Widgets\Dashboard\SalesTrendChart::class,
                \App\Filament\Widgets\Dashboard\QuoteFunnelChart::class,
                \App\Filament\Widgets\Dashboard\QuotesToFollowUp::class,
                \App\Filament\Widgets\Dashboard\CustomerActivityFeed::class,
                \App\Filament\Widgets\Dashboard\OverdueInvoices::class,
                \App\Filament\Widgets\Dashboard\UpcomingAppointments::class,
                \App\Filament\Widgets\Dashboard\TopQuoteProducts::class,
                MainDashboardStatsOverview::class,
                RevenueChart::class,
                OrdersChart::class,
                RecentOrdersTable::class,
                OrderStatsOverview::class,
                OrderStatusChart::class,
                QuoteStatsOverview::class,
                QuoteStatusChart::class,
                InvoiceStatsOverview::class,
                InvoiceStatusChart::class,
                CustomerStatsOverview::class,
                CustomerLifecycleChart::class,
                CustomersPerMonthChart::class,
                ProductStatsOverview::class,
                ProductsByCategoryChart::class,
                ProductReviewStatsOverview::class,
                CategoryStatsOverview::class,
                ProjectStatsOverview::class,
                ProjectStatusChart::class,
                TicketStatsOverview::class,
                TicketStatusChart::class,
                ConversationStatsOverview::class,
                ContactMessageStatsOverview::class,
                AppointmentStatsOverview::class,
                AppointmentsCalendarWidget::class,
                UserStatsOverview::class,
                RoleStatsOverview::class,
                TeamMemberStatsOverview::class,
                SupplierStatsOverview::class,
                MeasurementStatsOverview::class,
                ServiceStatsOverview::class,
                TestimonialStatsOverview::class,
                WarrantyClaimStatsOverview::class,
                CouponStatsOverview::class,
                NewsletterSubscriberStatsOverview::class,
                PageStatsOverview::class,
                FaqStatsOverview::class,
                GalleryItemStatsOverview::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentLanguageSwitcherPlugin::make()
                    ->locales(AdminSetLocale::SUPPORTED)
                    ->rememberLocale(days: 30),
                AdminLocalePlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            function (): ?string {
                if (app()->getLocale() !== 'ar') {
                    return null;
                }
                return '<script>document.documentElement.setAttribute("dir", "rtl"); document.documentElement.setAttribute("lang", "ar");</script>';
            },
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            function (): ?string {
                if (app()->getLocale() !== 'ar') {
                    return null;
                }
                return '<style>
                    html[dir="rtl"], [dir="rtl"] body { direction: rtl; text-align: right; }
                    [dir="rtl"] .fi-sidebar { direction: rtl; }
                    [dir="rtl"] .fi-sidebar-nav, [dir="rtl"] .fi-sidebar-group-label, [dir="rtl"] .fi-sidebar-item-label,
                    [dir="rtl"] .fi-sidebar-item a, [dir="rtl"] .fi-breadcrumbs, [dir="rtl"] .fi-dropdown-list,
                    [dir="rtl"] .fi-modal-content, [dir="rtl"] .fi-form, [dir="rtl"] .fi-table,
                    [dir="rtl"] .fi-pagination, [dir="rtl"] .fi-input, [dir="rtl"] .fi-select-input,
                    [dir="rtl"] .fi-ta-content, [dir="rtl"] .fi-ta-text, [dir="rtl"] .fi-infolist-content,
                    [dir="rtl"] .fi-section-content, [dir="rtl"] .fi-card-content { text-align: right; direction: rtl; }
                    [dir="rtl"] .fi-sidebar-item-icon { margin-left: 0.5rem; margin-right: 0; }
                    [dir="rtl"] .fi-dropdown-trigger { margin-right: 0; margin-left: 0.5rem; }
                    [dir="rtl"] .fi-mp-main-content { direction: rtl; }
                    [dir="rtl"] .fi-topbar { direction: rtl; }
                    [dir="rtl"] .fi-modal-window { direction: rtl; }
                    [dir="rtl"] .fi-page-heading { direction: rtl; text-align: right; }
                    [dir="rtl"] .fi-tabs { direction: rtl; }
                    [dir="rtl"] .fi-badge { direction: rtl; }
                    [dir="rtl"] .fi-fo-field-wrp { direction: rtl; }
                    [dir="rtl"] label { text-align: right; }
                    [dir="rtl"] .fi-fo-field-wrp-label { text-align: right; }
                    [dir="rtl"] .fi-ta-header { direction: rtl; }
                    [dir="rtl"] .fi-ta-filters { direction: rtl; }
                    [dir="rtl"] .fi-breadcrumbs ol { direction: rtl; }
                    [dir="rtl"] .fi-widget-content { direction: rtl; }
                    [dir="rtl"] .fi-page-header-actions { direction: rtl; }
                </style>';
            },
        );
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            function () {
                $path = public_path('front/js/appointments-map.js');
                $version = is_file($path) ? filemtime($path) : '1';
                return '<script src="' . asset('front/js/appointments-map.js') . '?v=' . $version . '"></script>';
            },
        );
    }
}
