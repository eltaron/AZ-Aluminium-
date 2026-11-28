<?php

namespace App\Exports;

use App\Models\Quote;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

/** Selected quotes as an Excel sheet (bulk "Export" on the quotes list). */
class QuotesExport implements FromArray, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    public function __construct(private array $ids)
    {
    }

    public function headings(): array
    {
        return ['Number', 'Date', 'Customer', 'Email', 'Salesperson', 'Status', 'Untaxed', 'VAT', 'Total', 'Expiration'];
    }

    public function array(): array
    {
        return Quote::with(['customer', 'createdBy'])->whereIn('id', $this->ids)->orderByDesc('id')->get()
            ->map(fn (Quote $q) => [
                $q->quote_number,
                ($q->quote_date ?? $q->created_at)?->format('Y-m-d'),
                $q->customer?->company_name ?: $q->customer?->contact_name,
                $q->customer?->email,
                $q->createdBy?->name,
                $q->status,
                (float) $q->subtotal,
                (float) $q->tax_amount,
                (float) $q->total,
                $q->valid_until?->format('Y-m-d'),
            ])->all();
    }
}
