<?php

namespace App\Filament\Pages;

use App\Models\FormDefinition;
use App\Models\PdfSubmission;
use Filament\Pages\Page;

class PdfTypes extends Page
{
    public static function getNavigationLabel(): string
    {
        return admin_t('PDF Types');
    }

    public function getTitle(): string
    {
        return admin_t('PDF Types');
    }

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.pdf-types';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 7;

    public array $pdfTypes = [];

    public function mount(): void
    {
        $types = PdfSubmission::pdfTypes();
        $definitions = FormDefinition::pluck('id', 'slug');
        foreach ($types as $key => $type) {
            $this->pdfTypes[$key] = [
                ...$type,
                'slug' => $key,
                'definition_id' => $definitions[$key] ?? null,
                'submissions_count' => PdfSubmission::where('pdf_type', $key)->count(),
                'public_url' => route('pdf-form.show', $key),
            ];
        }
    }
}
