@php
    use App\Models\Setting;
    // $locale, $show (section => true) and $lines come from App\Support\QuotePdf.
    $locale = $locale ?? \App\Support\QuotePdf::locale($quote);
    $show = $show ?? array_fill_keys(\App\Support\QuotePdf::defaultSections(), true);
    $lines = $lines ?? \App\Support\QuotePdf::lines($quote, $locale, array_keys($show));
    $rtl = $locale === 'ar';
    // DomPDF cannot join Arabic letters or order right-to-left text itself
    $s = fn ($text) => $rtl ? \App\Support\ArabicShaper::shape((string) $text) : (string) $text;
    $multi = fn ($text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))->map(fn ($l) => e($s($l)))->implode('<br>');
    $t = fn (string $key) => $s(__('quote_pdf.' . $key, [], $locale));
    $start = $rtl ? 'right' : 'left';
    $end = $rtl ? 'left' : 'right';
    // a sales order or invoice printed with this layout (App\Support\DocumentPdf)
    $doc = $doc ?? [];
    $docTitle = $doc['title'] ?? 'quotation';
    $docNumber = $doc['number'] ?? $quote->quote_number;
    $labelOf = fn ($key) => is_array($key) ? $t($key[0]) . $key[1] : $t($key);

    $companyName = Setting::getLocale('general', 'site_name', 'AZ Aluminium') ?: 'AZ Aluminium';
    $companyAddress = Setting::getLocale('general', 'site_address', '');
    $footerTop = array_filter([
        'WEB' => Setting::get('quotes', 'company_website', ''),
        'MAIL' => Setting::get('general', 'site_email', ''),
        'WHATSAPP' => Setting::get('whatsapp', 'business_number', '') ?: Setting::get('general', 'site_phone', ''),
    ]);
    $footerBottom = array_filter([
        'BTW' => Setting::get('quotes', 'company_vat', ''),
        'KVK' => Setting::get('quotes', 'company_kvk', ''),
        'IBAN' => Setting::get('quotes', 'company_iban', ''),
    ]);
    $termsUrl = Setting::get('quotes', 'terms_url', '');
    $logo = public_path('front/images/logo.png');
    $money = fn ($v) => number_format((float) $v, 2, ',', '.') . ' €';
    $qty = fn ($v) => number_format((float) $v, 2, ',', '.');
    $productLines = $quote->items->filter->isProductLine();
    $untaxed = $productLines->isNotEmpty() ? $productLines->sum->netAmount() : (float) $quote->subtotal;
    $taxes = $productLines->isNotEmpty() ? $quote->taxBreakdown() : [];
    $total = $productLines->isNotEmpty() ? $untaxed + array_sum($taxes) - (float) $quote->coupon_discount : (float) $quote->total;
    $customer = $quote->customer;
    $customerAddress = $quote->invoice_address ?: collect([$customer?->address, trim(($customer?->postal_code ?? '') . ' ' . ($customer?->city ?? '')), $customer?->country])->filter()->implode("\n");
    $salesperson = $quote->createdBy ? ($quote->createdBy->getTranslation('name', $locale) ?: $quote->createdBy->name) : null;

    // columns after the description, in reading order (mirrored for Arabic)
    $columns = array_filter([
        'quantity' => true,
        'unit_price' => ! empty($show['unit_price']),
        'discount' => ! empty($show['discount']),
        'taxes' => ! empty($show['taxes']),
        'amount' => true,
    ]);
    $columns = array_keys($columns);
    $colspan = count($columns) + 1;
    $ordered = $rtl ? array_merge(array_reverse($columns), ['description']) : array_merge(['description'], $columns);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
<meta charset="utf-8">
<title>{{ __('quote_pdf.' . $docTitle, [], $locale) }} - {{ $docNumber }}</title>
<style>
    @page { margin: 34px 40px {{ ! empty($show['footer']) ? 80 : 50 }}px 40px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5px; color: #222; text-align: {{ $start }}; }
    .footer { position: fixed; bottom: -58px; left: 0; right: 0; text-align: center; font-size: 8.5px; color: #c0392b; border-top: 1px solid #ddd; padding-top: 6px; }
    .footer b { color: #555; font-weight: normal; }
    table { border-collapse: collapse; }
    .head td { vertical-align: top; }
    .company { font-size: 10px; color: #444; line-height: 1.45; }
    .logo { width: 110px; }
    .customer { margin-top: 26px; margin-{{ $start }}: 55%; font-size: 10.5px; line-height: 1.45; }
    h1 { font-size: 22px; font-weight: normal; margin: 26px 0 10px; color: #111; }
    .meta td { padding: 0 {{ $rtl ? '0 0 34px' : '34px 0 0' }}; font-size: 10px; text-align: {{ $start }}; }
    .meta .label { font-weight: bold; color: #111; }
    table.lines { width: 100%; margin-top: 18px; }
    table.lines th { font-size: 9.5px; text-transform: uppercase; text-align: {{ $end }}; padding: 6px 6px; border-bottom: 1.5px solid #333; white-space: nowrap; }
    table.lines th.description { text-align: {{ $start }}; }
    table.lines td { padding: 7px 6px; vertical-align: top; text-align: {{ $end }}; border-bottom: 1px solid #e5e5e5; white-space: nowrap; }
    table.lines td.description { text-align: {{ $start }}; white-space: normal; }
    .name { font-weight: bold; }
    .variant { font-weight: bold; color: #1b405e; font-size: 9.8px; margin-top: 2px; }
    .desc { color: #444; font-size: 9.5px; line-height: 1.4; margin-top: 2px; }
    .thumb { width: 58px; height: 58px; }
    .thumb-cell { width: 64px; vertical-align: top; }
    table.specs { margin-top: 4px; width: 100%; }
    table.specs td { border: 0; padding: 1.5px 0; font-size: 8.8px; white-space: normal; text-align: {{ $start }}; }
    table.specs td.label { color: #666; width: 42%; }
    .detail-title { font-size: 9.2px; font-weight: bold; color: #333; margin-top: 4px; }
    tr.section td { background: #eef2f6; font-weight: bold; font-size: 11px; text-align: {{ $start }}; }
    tr.note td { font-style: italic; color: #555; text-align: {{ $start }}; white-space: normal; }
    table.totals { width: 42%; margin-{{ $start }}: 58%; margin-top: 14px; }
    table.totals td { padding: 6px 8px; border-bottom: 1px solid #e5e5e5; text-align: {{ $start }}; }
    table.totals td.amount { text-align: {{ $end }}; white-space: nowrap; }
    table.totals tr.grand td { background: #1b405e; color: #fff; font-weight: bold; font-size: 12px; border: 0; }
    .after { margin-top: 18px; font-size: 10px; }
    .after a { color: #1b405e; }
    .notes { margin-top: 16px; padding: 10px 12px; background: #f6f8fa; border-{{ $start }}: 3px solid #1b405e; font-size: 9.8px; line-height: 1.45; }
    .notes .title { font-weight: bold; margin-bottom: 4px; }
    table.signature { width: 100%; margin-top: 34px; }
    table.signature td { width: 33%; padding-top: 30px; border-top: 1px solid #999; font-size: 9.5px; color: #555; text-align: {{ $start }}; }
    table.signature td.gap { border: 0; width: 3%; }
    .sign-title { margin-top: 26px; font-weight: bold; font-size: 11px; }
</style>
</head>
<body>
@if (! empty($show['footer']))
<div class="footer">
    @if ($footerTop)
        <div>@foreach ($footerTop as $label => $value)<b>{{ $label }}:</b> {{ $value }}@if (! $loop->last) &nbsp;|&nbsp; @endif @endforeach</div>
    @endif
    @if ($footerBottom)
        <div>@foreach ($footerBottom as $label => $value)<b>{{ $label }}:</b> {{ $value }}@if (! $loop->last) &nbsp;|&nbsp; @endif @endforeach</div>
    @endif
</div>
@endif

@if (! empty($show['company']))
<table class="head" width="100%">
    @php
        $companyCell = '<td class="company" style="text-align: ' . $start . '">' . e($s($companyName)) . '<br>' . $multi($companyAddress) . '</td>';
        $logoCell = '<td style="text-align: ' . $end . '; width: 130px;">' . (is_file($logo) ? '<img class="logo" src="' . e($logo) . '" alt="AZ Aluminium">' : '') . '</td>';
    @endphp
    {{-- company at the reading start, logo at the end --}}
    <tr>{!! $rtl ? $logoCell . $companyCell : $companyCell . $logoCell !!}</tr>
</table>
@endif

@if (! empty($show['customer']))
<div class="customer">
    <strong>{{ $s($customer?->company_name ?: $customer?->contact_name) }}</strong><br>
    @if ($customer?->company_name && $customer?->contact_name && $customer->contact_name !== $customer->company_name){{ $s($customer->contact_name) }}<br>@endif
    {!! $multi($customerAddress) !!}
    @if ($customer?->vat_number)<br>{{ $t('vat') }}: {{ $customer->vat_number }}@endif
</div>
@endif

<h1>@if ($rtl){{ $docNumber }} # {{ $t($docTitle) }}@else{{ $t($docTitle) }} # {{ $docNumber }}@endif</h1>

@if (! empty($show['meta']))
@php
    $meta = isset($doc['meta']) ? array_map(fn ($row) => [$t($row[0]), $s($row[1] ?? '—')], $doc['meta']) : [
        [$t('quotation_date'), ($quote->quote_date ?? $quote->created_at)?->format('d/m/Y')],
        [$t('expiration'), $quote->valid_until?->format('d/m/Y') ?? '—'],
        [$t('salesperson'), $s($salesperson ?? '—')],
    ];
    $meta = $rtl ? array_reverse($meta) : $meta;
@endphp
<table class="meta" @if ($rtl) align="right" @endif>
    <tr>@foreach ($meta as [$label, $value])<td class="label">{{ $label }}</td>@endforeach</tr>
    <tr>@foreach ($meta as [$label, $value])<td>{{ $value }}</td>@endforeach</tr>
</table>
@endif

<table class="lines">
    <thead>
        <tr>
            @foreach ($ordered as $column)
                <th class="{{ $column === 'description' ? 'description' : '' }}" @if ($column === 'description') style="width:{{ 46 + (5 - count($columns)) * 8 }}%" @endif>{{ $t($column) }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @foreach ($lines as $line)
        @php $item = $line['item']; @endphp
        @if ($line['type'] === 'section')
            <tr class="section"><td colspan="{{ $colspan }}">{{ $s($line['name']) }}</td></tr>
        @elseif ($line['type'] === 'note')
            <tr class="note"><td colspan="{{ $colspan }}">{!! $multi($line['description']) !!}</td></tr>
        @else
            <tr>
                @foreach ($ordered as $column)
                    @switch($column)
                        @case('description')
                            <td class="description">
                                @php
                                    ob_start();
                                @endphp
                                <div class="name">{{ $s($line['name']) }}</div>
                                @if (! empty($line['variant']))<div class="variant">{{ $s($line['variant']) }}</div>@endif
                                @if (! empty($show['descriptions']) && filled($line['description']))<div class="desc">{!! $multi($line['description']) !!}</div>@endif
                                @if (! empty($show['descriptions']) && ! empty($item->options['width']) && empty($item->options['selections']) && ! $item->configurator_group_id && blank($line['description']))
                                    <div class="desc">{{ rtrim(rtrim(number_format((float) $item->options['width'], 2, ',', ''), '0'), ',') }} m @if (!empty($item->options['depth']))× {{ rtrim(rtrim(number_format((float) $item->options['depth'], 2, ',', ''), '0'), ',') }} m @endif</div>
                                @endif
                                @foreach ($line['details'] as $detail)
                                    @if (! empty($detail['title']))<div class="detail-title">{{ $s($detail['title']) }}</div>@endif
                                    @if (! empty($detail['specs']))
                                        <table class="specs">
                                            @foreach ($detail['specs'] as $spec)
                                                <tr>
                                                    @if ($rtl)
                                                        <td>{{ $s($spec['value'] ?? '') }}</td><td class="label">{{ $s($spec['label'] ?? '') }}</td>
                                                    @else
                                                        <td class="label">{{ $spec['label'] ?? '' }}</td><td>{{ $spec['value'] ?? '' }}</td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif
                                @endforeach
                                @php $content = ob_get_clean(); @endphp
                                @if (! empty($line['image']))
                                    <table width="100%"><tr>
                                        @if ($rtl)<td style="border:0;padding:0;white-space:normal;text-align:right">{!! $content !!}</td><td class="thumb-cell" style="border:0;padding:0 8px 0 0"><img class="thumb" src="{{ $line['image'] }}" alt=""></td>
                                        @else<td class="thumb-cell" style="border:0;padding:0 8px 0 0"><img class="thumb" src="{{ $line['image'] }}" alt=""></td><td style="border:0;padding:0;white-space:normal;text-align:left">{!! $content !!}</td>@endif
                                    </tr></table>
                                @else
                                    {!! $content !!}
                                @endif
                            </td>
                            @break
                        @case('quantity')
                            <td>@if ($rtl){{ $s(__('quote_pdf.units.' . ($item->unit ?: 'piece'), [], $locale)) }} {{ $qty($item->quantity) }}@else{{ $qty($item->quantity) }} {{ __('quote_pdf.units.' . ($item->unit ?: 'piece'), [], $locale) }}@endif</td>
                            @break
                        @case('unit_price')
                            <td>{{ $money($item->unit_price) }}</td>
                            @break
                        @case('discount')
                            <td>{{ $qty($item->discount_percent) }}</td>
                            @break
                        @case('taxes')
                            <td>@if ((float) $item->tax_rate > 0)@if ($rtl){{ $t('vat') }} {{ (float) $item->tax_rate }}%@else{{ (float) $item->tax_rate }}% {{ $t('vat') }}@endif @else 0% @endif</td>
                            @break
                        @case('amount')
                            <td>{{ $money($item->netAmount()) }}</td>
                            @break
                    @endswitch
                @endforeach
            </tr>
        @endif
    @endforeach
    </tbody>
</table>

{{-- older quotes without line details: the configuration of the quote itself --}}
@if (! empty($show['details']) && collect($lines)->every(fn ($l) => empty($l['details'])) && ! $quote->items->contains(fn ($i) => ! empty($i->options['selections'])) && ! empty($quote->configurator_data['selections'] ?? null))
    @php $selections = \App\Support\ConfiguratorData::normalizeSelections($quote->configurator_data['selections']); @endphp
    <div class="notes">
        <div class="title">{{ $t('configured_veranda') }}</div>
        @foreach ($selections as $selection)
            <div><strong>{{ $s($selection['group_name']) }}</strong>: {{ $s($selection['option_name']) }}@if (! empty($selection['sub_option_name'])) » {{ $s($selection['sub_option_name']) }}@endif</div>
        @endforeach
    </div>
@endif

@if (! empty($show['totals']))
@php
    $totals = [[$t('untaxed'), $money($untaxed), false]];
    foreach ($taxes as $rate => $amount) {
        if ((float) $rate > 0) $totals[] = [$t('vat') . ' ' . (float) $rate . '%', $money($amount), false];
    }
    if ((float) $quote->coupon_discount > 0) $totals[] = [$t('coupon'), '- ' . $money($quote->coupon_discount), false];
    $totals[] = [$t('total'), $money($total), true];
    if (! empty($doc['totals'])) {
        $totals = array_map(fn ($row) => [$labelOf($row[0]), $row[1], $row[2]], $doc['totals']);
    }
    if (! empty($show['payments']) && ! empty($doc['payments'])) {
        $totals = array_merge(array_map(fn ($row) => [$row[0], $row[1], false], $totals), array_map(fn ($row) => [$labelOf($row[0]), $row[1], $row[2]], $doc['payments']));
    }
@endphp
<table class="totals">
    @foreach ($totals as [$label, $amount, $grand])
        <tr @if ($grand) class="grand" @endif>
            @if ($rtl)<td class="amount">{{ $amount }}</td><td>{{ $label }}</td>@else<td>{{ $label }}</td><td class="amount">{{ $amount }}</td>@endif
        </tr>
    @endforeach
</table>
@endif

<div class="after">
    @php $paymentTerms = array_key_exists('payment_terms', $doc) ? $doc['payment_terms'] : $quote->payment_terms; @endphp
    @if (! empty($show['payment_terms']) && $paymentTerms)
        <div>@if ($rtl){{ $s(__('quote_pdf.payment.' . $paymentTerms, [], $locale)) }} :{{ $t('payment_terms') }}@else{{ $t('payment_terms') }}: {{ __('quote_pdf.payment.' . $paymentTerms, [], $locale) }}@endif</div>
    @endif
    @if (! empty($show['terms']) && $termsUrl)
        <div>@if ($rtl)<a href="{{ $termsUrl }}">{{ $termsUrl }}</a> :{{ $t('terms') }}@else{{ $t('terms') }}: <a href="{{ $termsUrl }}">{{ $termsUrl }}</a>@endif</div>
    @endif
</div>

@php $notesText = array_key_exists('notes', $doc) ? $doc['notes'] : $quote->notes; @endphp
@if (! empty($show['notes']) && filled($notesText))
    <div class="notes">
        <div class="title">{{ $t('notes') }}</div>
        {!! $multi($notesText) !!}
    </div>
@endif

@if (! empty($show['signature']))
    <div class="sign-title">{{ $t('signature') }}</div>
    @php $signCells = [$t('signature_name'), $t('signature_date'), $t('signature_sign')]; $signCells = $rtl ? array_reverse($signCells) : $signCells; @endphp
    <table class="signature"><tr>
        @foreach ($signCells as $cell)
            <td>{{ $cell }}</td>@if (! $loop->last)<td class="gap"></td>@endif
        @endforeach
    </tr></table>
@endif
</body>
</html>
