<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\CustomerEvent;
use Filament\Widgets\Widget;

/** Latest steps of the customers (account, quote request, acceptance, payment, ticket ...). */
class CustomerActivityFeed extends Widget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 5;

    protected static string $view = 'filament.widgets.customer-activity-feed';

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 1];

    protected static ?string $pollingInterval = '30s';

    protected function getViewData(): array
    {
        return [
            'events' => CustomerEvent::with('customer')->latest('created_at')->latest('id')->limit(12)->get(),
            'today' => CustomerEvent::where('created_at', '>=', today())->count(),
        ];
    }
}
