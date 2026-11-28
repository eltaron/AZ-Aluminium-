<?php

namespace App\Filament\Resources\PdfSubmissionResource\Pages;

use App\Filament\Resources\PdfSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPdfSubmissions extends ListRecords
{
    protected static string $resource = PdfSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
