<?php

namespace App\Filament\Support;

use App\Models\ConfiguratorOption;
use Filament\Forms;
use Filament\Forms\Get;

/** Price of a quote-product choice: the amount and how it counts (fixed, per m², per metre, % of the veranda). */
class OptionPriceFields
{
    public static function make(): array
    {
        return [
            Forms\Components\Select::make('price_unit')
                ->label(admin_t('Price type'))
                ->options(collect(ConfiguratorOption::PRICE_UNITS)->map(fn ($label) => admin_t($label))->all())
                ->default('fixed')
                ->selectablePlaceholder(false)
                ->live()
                ->helperText(admin_t('A price list of the quote product (by size) goes before this price.')),
            Forms\Components\TextInput::make('price_adjustment')
                ->label(fn (Get $get) => ($get('price_unit') === 'percent') ? admin_t('Percentage') : admin_t('Price Adjustment (€)'))
                ->numeric()
                ->default(0)
                ->prefix(fn (Get $get) => $get('price_unit') === 'percent' ? null : '€')
                ->suffix(fn (Get $get) => match ($get('price_unit')) {
                    'percent' => '%',
                    'm2' => '/ m²',
                    'm3' => '/ m³',
                    'width', 'depth', 'height' => '/ m',
                    default => null,
                }),
        ];
    }

    /** "€ 50", "€ 12 / m²", "8 %" for the choices table. */
    public static function label(ConfiguratorOption $option): string
    {
        $amount = (float) $option->price_adjustment;
        $money = \Illuminate\Support\Number::currency($amount, 'EUR');

        return match ($option->price_unit ?: 'fixed') {
            'percent' => rtrim(rtrim(number_format($amount, 2, ',', ''), '0'), ',') . ' % ' . admin_t('of the veranda'),
            'm2' => $money . ' / m²',
            'm3' => $money . ' / m³',
            'width' => $money . ' / m ' . admin_t('width'),
            'depth' => $money . ' / m ' . admin_t('depth'),
            'height' => $money . ' / m ' . admin_t('height'),
            default => $money,
        };
    }
}
