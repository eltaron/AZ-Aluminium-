<?php

namespace App\Filament\Resources\ConfiguratorPricingResource\Pages;

use App\Filament\Resources\ConfiguratorGroupResource;
use App\Filament\Resources\ConfiguratorPricingResource;
use App\Filament\Support\PriceListActions;
use App\Models\ConfiguratorPricing;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Str;

class ListConfiguratorPricings extends ListRecords
{
    protected static string $resource = ConfiguratorPricingResource::class;

    public function getTabs(): array
    {
        return [
            'systems' => Tab::make(admin_t('Systems (width × depth)'))
                ->icon('heroicon-o-home-modern')
                ->badge(fn () => ConfiguratorPricing::whereNull('group_id')->count())
                ->modifyQueryUsing(fn ($query) => $query->whereNull('group_id')),
            'quote_products' => Tab::make(admin_t('Quote products'))
                ->icon('heroicon-o-cube')
                ->badge(fn () => ConfiguratorPricing::whereNotNull('group_id')->count())
                ->modifyQueryUsing(fn ($query) => $query->whereNotNull('group_id')),
        ];
    }

    public function updatedActiveTab(): void
    {
        parent::updatedActiveTab();
        // grouping / columns depend on the tab
        $this->resetTable();
        $this->tableGrouping = null;
    }

    protected function getHeaderActions(): array
    {
        // which price list the template / export / import is for
        $target = [
            Forms\Components\ToggleButtons::make('list_type')
                ->label(admin_t('Price list of'))
                ->options(['system' => admin_t('A system'), 'quote_product' => admin_t('A quote product')])
                ->default(fn () => $this->activeTab === 'quote_products' ? 'quote_product' : 'system')
                ->inline()
                ->live(),
            Forms\Components\Select::make('product_id')
                ->label(admin_t('System'))
                ->options(fn () => ConfiguratorGroupResource::systemOptions())
                ->placeholder(admin_t('General price list'))
                ->searchable()
                ->visible(fn (Forms\Get $get) => $get('list_type') !== 'quote_product'),
            Forms\Components\Select::make('group_id')
                ->label(admin_t('Quote product'))
                ->options(fn () => ConfiguratorPricingResource::quoteProductOptions())
                ->searchable()
                ->required(fn (Forms\Get $get) => $get('list_type') === 'quote_product')
                ->visible(fn (Forms\Get $get) => $get('list_type') === 'quote_product'),
        ];

        $resolve = fn (array $data) => ($data['list_type'] ?? 'system') === 'quote_product'
            ? ['product_id' => null, 'group_id' => (int) $data['group_id']]
            : ['product_id' => filled($data['product_id'] ?? null) ? (int) $data['product_id'] : null, 'group_id' => null];

        $fileName = function (array $t) {
            if ($t['group_id']) {
                return Str::slug(ConfiguratorPricingResource::quoteProductOptions()[$t['group_id']] ?? 'quote-product');
            }

            return $t['product_id'] ? Str::slug(ConfiguratorGroupResource::systemOptions()[$t['product_id']] ?? 'system') : 'general';
        };

        return [
            Actions\ActionGroup::make(PriceListActions::make(Actions\Action::class, $resolve, $target, $fileName))
                ->label(admin_t('Excel'))
                ->icon('heroicon-o-table-cells')
                ->button()
                ->color('gray'),
            Actions\CreateAction::make(),
        ];
    }
}
