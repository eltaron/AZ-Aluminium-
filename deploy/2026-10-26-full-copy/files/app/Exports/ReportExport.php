<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

/** A built report (App\Reports\ReportBuilder) as an Excel sheet: title, period, table, totals and summary. */
class ReportExport implements FromArray, ShouldAutoSize, WithTitle, WithEvents, WithStrictNullComparison
{
    private int $headerRow = 4;

    public function __construct(private array $report) {}

    public function array(): array
    {
        $r = $this->report;
        $keys = array_keys($r['columns']);
        $rows = [
            [$r['title']],
            [$r['period']],
            [],
            array_map(fn ($c) => $c[0], array_values($r['columns'])),
        ];
        foreach ($r['rows'] as $row) {
            $rows[] = array_map(fn ($k) => $this->cell($row[$k] ?? null, $r['columns'][$k][1]), $keys);
        }
        if (! empty($r['totals'])) {
            $rows[] = array_map(fn ($k) => $this->cell($r['totals'][$k] ?? null, is_string($r['totals'][$k] ?? null) ? 'text' : $r['columns'][$k][1]), $keys);
        }
        if (! empty($r['summary'])) {
            $rows[] = [];
            foreach ($r['summary'] as $label => $value) {
                $rows[] = [$label, $value];
            }
        }

        return $rows;
    }

    private function cell($value, string $type)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return match ($type) {
            'money', 'number' => (float) $value,
            'percent' => (float) $value / 100,
            default => (string) $value,
        };
    }

    public function title(): string
    {
        return mb_substr(preg_replace('/[\\\\\/?*\[\]:]/', ' ', $this->report['title']), 0, 31);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $r = $this->report;
                $columns = array_values($r['columns']);
                $last = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(max(count($columns), 2));
                $dataEnd = $this->headerRow + count($r['rows']) + (empty($r['totals']) ? 0 : 1);

                if (! empty($r['rtl'])) {
                    $sheet->setRightToLeft(true);
                }
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);
                $sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setRGB('64748B');
                $sheet->getStyle("A{$this->headerRow}:{$last}{$this->headerRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1B405E']],
                ]);
                $sheet->freezePane('A' . ($this->headerRow + 1));
                if (! empty($r['totals'])) {
                    $sheet->getStyle("A{$dataEnd}:{$last}{$dataEnd}")->applyFromArray([
                        'font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E2E8F0']],
                    ]);
                }
                foreach ($columns as $i => [$label, $type]) {
                    $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                    $range = $col . ($this->headerRow + 1) . ':' . $col . $dataEnd;
                    $format = match ($type) { 'money' => '€ #,##0.00', 'percent' => '0.0%', 'number' => '#,##0.##', default => null };
                    if ($format) {
                        $sheet->getStyle($range)->getNumberFormat()->setFormatCode($format);
                    }
                }
                if (! empty($r['summary'])) {
                    $start = $dataEnd + 2;
                    $sheet->getStyle("A{$start}:A" . ($start + count($r['summary']) - 1))->getFont()->setBold(true);
                }
            },
        ];
    }
}
