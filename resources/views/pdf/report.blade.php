@php
    // DomPDF cannot join Arabic letters or reorder right-to-left text itself
    $t = fn ($text) => $report['rtl'] ? \App\Support\ArabicShaper::shape((string) $text) : (string) $text;
    $format = function ($value, string $type) {
        if ($value === null || $value === '') return '';
        return match ($type) {
            'money' => '€ ' . number_format((float) $value, 2, ',', '.'),
            'percent' => number_format((float) $value, 1, ',', '.') . '%',
            'number' => rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ','),
            default => (string) $value,
        };
    };
    $columns = $report['columns'];
    if ($report['rtl']) {
        $columns = array_reverse($columns, true); // first column on the right
    }
    $align = $report['rtl'] ? 'right' : 'left';
    $company = \App\Support\EmailBranding::siteName();
    $brand = \App\Support\EmailBranding::brandColor();
@endphp
<!DOCTYPE html>
<html lang="{{ $report['locale'] }}">
<head>
<meta charset="utf-8">
<title>{{ $report['title'] }}</title>
<style>
    @page { margin: 22px 26px 40px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #1f2937; }
    .head { border-bottom: 3px solid {{ $brand }}; padding-bottom: 8px; margin-bottom: 12px; }
    .head table { width: 100%; }
    .company { font-size: 11px; color: {{ $brand }}; font-weight: bold; }
    h1 { font-size: 17px; margin: 0 0 2px; color: #0f172a; }
    .muted { color: #64748b; }
    .summary { width: 100%; margin-bottom: 12px; border-collapse: separate; border-spacing: 6px 0; }
    .summary td { background: #f1f5f9; border-radius: 6px; padding: 7px 9px; vertical-align: top; }
    .summary .label { font-size: 8px; color: #64748b; text-transform: uppercase; }
    .summary .value { font-size: 12px; font-weight: bold; color: #0f172a; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: {{ $brand }}; color: #fff; font-size: 8.5px; padding: 5px 6px; text-align: {{ $align }}; }
    table.data td { padding: 4px 6px; border-bottom: 1px solid #e5e7eb; text-align: {{ $align }}; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f8fafc; }
    table.data td.num, table.data th.num { text-align: right; white-space: nowrap; }
    table.data tr.total td { font-weight: bold; background: #e2e8f0; border-top: 2px solid {{ $brand }}; }
    .footer { position: fixed; bottom: -26px; left: 0; right: 0; font-size: 8px; color: #94a3b8; }
    .empty { padding: 30px; text-align: center; color: #94a3b8; }
</style>
</head>
<body>
<div class="footer">{{ $company }} · {{ $t(admin_t('Generated')) }} {{ $report['generated'] }}</div>
<div class="head">
    <table><tr>
        <td style="text-align: {{ $align }}">
            <div class="company">{{ $company }}</div>
            <h1>{{ $t($report['title']) }}</h1>
            <div class="muted">{{ $t($report['period']) }}</div>
        </td>
    </tr></table>
</div>

@if (! empty($report['summary']))
    <table class="summary"><tr>
        @foreach ($report['rtl'] ? array_reverse(array_slice($report['summary'], 0, 6, true), true) : array_slice($report['summary'], 0, 6, true) as $label => $value)
            <td><div class="label">{{ $t($label) }}</div><div class="value">{{ $t($value) }}</div></td>
        @endforeach
    </tr></table>
@endif

@if (empty($report['rows']))
    <div class="empty">{{ $t(admin_t('No data for this period')) }}</div>
@else
    <table class="data">
        <thead><tr>
            @foreach ($columns as $key => [$label, $type])
                <th class="{{ in_array($type, ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $t($label) }}</th>
            @endforeach
        </tr></thead>
        <tbody>
            @foreach ($report['rows'] as $row)
                <tr>
                    @foreach ($columns as $key => [$label, $type])
                        <td class="{{ in_array($type, ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $t($format($row[$key] ?? null, $type)) }}</td>
                    @endforeach
                </tr>
            @endforeach
            @if (! empty($report['totals']))
                <tr class="total">
                    @foreach ($columns as $key => [$label, $type])
                        @php $value = $report['totals'][$key] ?? null; @endphp
                        <td class="{{ in_array($type, ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $t(is_string($value) ? $value : $format($value, $type)) }}</td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>
@endif
</body>
</html>
