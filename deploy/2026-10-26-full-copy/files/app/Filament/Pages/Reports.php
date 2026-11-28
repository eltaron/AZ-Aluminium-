<?php

namespace App\Filament\Pages;

use App\Exports\ReportExport;
use App\Reports\ReportBuilder;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/** Advanced reports: choose report, period, statuses and language; preview, then download PDF or Excel. */
class Reports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static string $view = 'filament.pages.reports';
    protected static ?int $navigationSort = 5;

    public ?array $filters = [];

    public static function getNavigationGroup(): ?string
    {
        return admin_t('Sales');
    }

    public static function getNavigationLabel(): string
    {
        return admin_t('Reports');
    }

    public function getTitle(): string
    {
        return admin_t('Reports');
    }

    public function mount(): void
    {
        $this->form->fill([
            'report' => request('report', 'sales_summary'),
            'period' => 'this_year',
            'from' => now()->startOfYear()->toDateString(),
            'to' => now()->toDateString(),
            'statuses' => [],
            'locale' => app()->getLocale(),
        ]);
    }

    /** Ready-made periods. */
    public static function periods(): array
    {
        return [
            'this_month' => admin_t('This month'), 'last_month' => admin_t('Last month'), 'this_quarter' => admin_t('This quarter'),
            'this_year' => admin_t('This year'), 'last_year' => admin_t('Last year'), 'last_30' => admin_t('Last 30 days'),
            'last_90' => admin_t('Last 90 days'), 'custom' => admin_t('Custom period'),
        ];
    }

    private static function periodRange(string $period): ?array
    {
        return match ($period) {
            'this_month' => [now()->startOfMonth(), now()],
            'last_month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            'this_quarter' => [now()->firstOfQuarter(), now()],
            'this_year' => [now()->startOfYear(), now()],
            'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            'last_30' => [now()->subDays(30), now()],
            'last_90' => [now()->subDays(90), now()],
            default => null,
        };
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'md' => 2, 'xl' => 6])->schema([
                Forms\Components\Select::make('report')
                    ->label(admin_t('Report'))
                    ->options(collect(ReportBuilder::REPORTS)->map(fn ($r, $key) => ReportBuilder::name($key))->all())
                    ->required()->native(false)->live()
                    ->afterStateUpdated(fn (Forms\Set $set) => $set('statuses', []))
                    ->columnSpan(['default' => 1, 'xl' => 2]),
                Forms\Components\Select::make('period')
                    ->label(admin_t('Period'))
                    ->options(static::periods())->native(false)->live()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($range = static::periodRange((string) $state)) {
                            $set('from', $range[0]->toDateString());
                            $set('to', $range[1]->toDateString());
                        }
                    }),
                Forms\Components\DatePicker::make('from')->label(admin_t('From'))->native(false)->displayFormat('d-m-Y')->required()->live()
                    ->afterStateUpdated(fn (Forms\Set $set) => $set('period', 'custom')),
                Forms\Components\DatePicker::make('to')->label(admin_t('To'))->native(false)->displayFormat('d-m-Y')->required()->live()
                    ->afterStateUpdated(fn (Forms\Set $set) => $set('period', 'custom')),
                Forms\Components\Select::make('locale')
                    ->label(admin_t('Language of the report'))
                    ->options(['nl' => 'Nederlands', 'en' => 'English', 'ar' => 'العربية', 'de' => 'Deutsch', 'fr' => 'Français', 'tr' => 'Türkçe'])
                    ->native(false)->live()->required(),
                Forms\Components\Select::make('statuses')
                    ->label(admin_t('Status'))
                    ->multiple()
                    ->placeholder(admin_t('All statuses'))
                    ->options(fn (Forms\Get $get) => collect(ReportBuilder::REPORTS[$get('report')][1] ?? [])
                        ->mapWithKeys(fn ($s) => [$s => \App\Support\EmailTemplates::status($s)])->all())
                    ->visible(fn (Forms\Get $get) => ! empty(ReportBuilder::REPORTS[$get('report')][1] ?? []))
                    ->live()
                    ->columnSpanFull(),
            ]),
        ])->statePath('filters');
    }

    /** The report for the current filters (in the chosen language). */
    public function getReport(): array
    {
        $f = $this->filters;
        $from = filled($f['from'] ?? null) ? Carbon::parse($f['from']) : now()->startOfYear();
        $to = filled($f['to'] ?? null) ? Carbon::parse($f['to']) : now();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return (new ReportBuilder($f['report'] ?? 'sales_summary', $from, $to, $f['statuses'] ?? [], $f['locale'] ?? app()->getLocale()))->build();
    }

    private function fileName(array $report, string $extension): string
    {
        return Str::slug($report['title']) . '-' . ($this->filters['from'] ?? '') . '-' . ($this->filters['to'] ?? '') . '.' . $extension;
    }

    public function downloadPdf()
    {
        $report = $this->getReport();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.report', ['report' => $report])
            ->setPaper('a4', count($report['columns']) > 6 ? 'landscape' : 'portrait');

        return response()->streamDownload(fn () => print($pdf->output()), $this->fileName($report, 'pdf'));
    }

    public function downloadExcel()
    {
        $report = $this->getReport();

        return Excel::download(new ReportExport($report), $this->fileName($report, 'xlsx'));
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('pdf')->label(admin_t('Download PDF'))->icon('heroicon-o-document-arrow-down')->color('danger')
                ->action(fn () => $this->downloadPdf()),
            Actions\Action::make('excel')->label(admin_t('Download Excel'))->icon('heroicon-o-table-cells')->color('success')
                ->action(fn () => $this->downloadExcel()),
        ];
    }
}
