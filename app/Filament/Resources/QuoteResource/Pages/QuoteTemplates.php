<?php

namespace App\Filament\Resources\QuoteResource\Pages;

use App\Filament\Resources\QuoteResource;
use App\Models\Quote;
use App\Models\Setting;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;

class QuoteTemplates extends Page
{
    protected static string $resource = QuoteResource::class;

    protected static string $view = 'filament.resources.quote-resource.pages.quote-templates';

    public ?string $selectedTemplate = 'minimal';
    public ?string $templateNote = null;

    public function mount(): void
    {
        $this->selectedTemplate = Setting::get('quotes', 'template', 'minimal');
        $this->templateNote = Setting::get('quotes', 'template_note', '');
    }

    public function preview(): void
    {
        $this->persistSelection();

        $quote = Quote::latest('id')->first();
        if (!$quote) {
            Notification::make()
                ->title(__('admin.quotes.no_quote_preview'))
                ->warning()
                ->send();
            return;
        }

        $this->dispatch('open-template-preview', url: route('admin.quote-template.preview', ['template' => $this->selectedTemplate]));
    }

    public function setAsDefault(): void
    {
        $this->persistSelection();

        Notification::make()
            ->title(__('admin.quotes.template_saved'))
            ->success()
            ->send();
    }

    protected function persistSelection(): void
    {
        Setting::set('quotes', 'template', $this->selectedTemplate ?? 'minimal');
        Setting::set('quotes', 'template_note', $this->templateNote ?? '');
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('selectedTemplate')
                ->label(admin_t('Template'))
                ->options([
                    'minimal' => admin_t('Minimal'),
                    'detailed' => admin_t('Detailed'),
                    'professional' => admin_t('Professional'),
                ])
                ->default('minimal')
                ->required(),
            Forms\Components\Textarea::make('templateNote')
                ->label(admin_t('Custom Note / Template Description'))
                ->rows(4),
        ];
    }
}
