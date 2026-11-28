@extends('layouts.app')

@section('title', __('frontend.public_quote.title', ['ref' => $quote->quote_number]))

@push('styles')
<style>
.quote-container { max-width: 900px; margin: 60px auto; padding: 0 20px; }
.quote-header { background: linear-gradient(135deg, #1b405e 0%, #0d122b 100%); color: #fff; padding: 40px; border-radius: 20px 20px 0 0; }
.quote-header h1 { margin: 0; font-size: 28px; }
.quote-header .quote-meta { opacity: 0.85; margin-top: 10px; font-size: 14px; display: flex; flex-wrap: wrap; gap: 6px 18px; align-items: center; }
.quote-body { background: #fff; padding: 40px; border: 1px solid #edf2f7; }
.quote-items { width: 100%; border-collapse: collapse; margin: 20px 0; }
.quote-items th { background: #f8fafc; color: #1b405e; padding: 12px; text-align: start; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
.quote-items td { padding: 12px; border-bottom: 1px solid #f1f4f9; vertical-align: top; }
.quote-items td.num, .quote-items th.num { text-align: end; white-space: nowrap; }
.quote-items tr.section td { background: #f1f5f9; font-weight: 700; color: #1b405e; }
.quote-items tr.note td { font-style: italic; color: #64748b; }
.quote-items .desc { color: #64748b; font-size: 13px; margin-top: 4px; }
.quote-total { text-align: end; font-size: 20px; font-weight: bold; color: #1b405e; padding: 20px 0; border-top: 2px solid #1b405e; margin-top: 20px; }
.quote-total .sub { font-size: 14px; color: #666; font-weight: normal; }
.quote-actions { background: #f8fafc; padding: 30px; border-radius: 0 0 20px 20px; border: 1px solid #edf2f7; border-top: none; text-align: center; }
.quote-actions .btn { padding: 14px 34px; margin: 6px; border-radius: 10px; font-weight: 600; text-decoration: none; display: inline-block; border: 0; }
.quote-actions textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 10px; }
.quote-answer-form { display: none; margin-top: 20px; text-align: start; }
.btn-accept { background: #10b981; color: #fff; }
.btn-reject { background: #ef4444; color: #fff; }
.btn-negotiate { background: #f59e0b; color: #fff; }
.status-badge { display: inline-block; padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 600; background: rgba(255,255,255,.15); }
.status-accepted, .status-active, .status-completed { background: #d1fae5; color: #065f46; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-sent, .status-viewed { background: #dbeafe; color: #1e40af; }
@media (max-width: 640px) { .quote-header, .quote-body { padding: 24px; } .quote-items { font-size: 13px; } }
</style>
@endpush

@section('content')
@php
    $money = fn ($v) => '€ ' . number_format((float) $v, 2, ',', '.');
    $token = encrypt($quote->id);
    $statusLabel = \App\Support\EmailTemplates::status($quote->status);
@endphp
<div class="quote-container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="quote-header">
        <h1>{{ __('frontend.public_quote.title', ['ref' => $quote->quote_number]) }}</h1>
        <div class="quote-meta">
            <span>{{ __('frontend.public_quote.date') }}: {{ ($quote->quote_date ?? $quote->created_at)?->format('d-m-Y') }}</span>
            <span>{{ __('frontend.public_quote.valid_until') }}: {{ $quote->valid_until?->format('d-m-Y') ?? '—' }}</span>
            <span class="status-badge status-{{ $quote->status }}">{{ $statusLabel }}</span>
        </div>
    </div>

    <div class="quote-body">
        <div style="margin-bottom: 20px;">
            @if ($quote->customer?->company_name)<strong>{{ __('frontend.public_quote.customer') }}:</strong> {{ $quote->customer->company_name }}<br>@endif
            <strong>{{ __('frontend.public_quote.contact') }}:</strong> {{ $quote->customer?->contact_name ?? '—' }}<br>
            <strong>{{ __('frontend.public_quote.email') }}:</strong> {{ $quote->customer?->email ?? '—' }}
        </div>

        <table class="quote-items">
            <thead><tr>
                <th>{{ __('frontend.public_quote.product') }}</th>
                <th class="num">{{ __('frontend.public_quote.quantity') }}</th>
                <th class="num">{{ __('frontend.public_quote.unit_price') }}</th>
                <th class="num">{{ __('frontend.public_quote.amount') }}</th>
            </tr></thead>
            <tbody>
            @foreach ($quote->items as $item)
                @if ($item->display_type === 'section')
                    <tr class="section"><td colspan="4">{{ $item->product_name }}</td></tr>
                @elseif ($item->display_type === 'note')
                    <tr class="note"><td colspan="4">{!! nl2br(e($item->description)) !!}</td></tr>
                @else
                    <tr>
                        <td>
                            {{ $item->product_name ?: $item->description }}
                            @if ($item->product_name && $item->description)<div class="desc">{!! nl2br(e($item->description)) !!}</div>@endif
                        </td>
                        <td class="num">{{ rtrim(rtrim(number_format((float) $item->quantity, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="num">{{ $money($item->unit_price) }}</td>
                        <td class="num">{{ $money($item->subtotal ?? ((float) $item->quantity * (float) $item->unit_price)) }}</td>
                    </tr>
                @endif
            @endforeach
            </tbody>
        </table>

        <div class="quote-total">
            <div class="sub">{{ __('frontend.public_quote.subtotal') }}: {{ $money($quote->subtotal) }}</div>
            @if ($quote->discount_amount > 0)
                <div class="sub" style="color:#ef4444;">{{ __('frontend.public_quote.discount') }}: −{{ $money($quote->discount_amount) }}</div>
            @endif
            @if ($quote->tax_amount > 0)
                <div class="sub">{{ __('frontend.public_quote.vat') }}: {{ $money($quote->tax_amount) }}</div>
            @endif
            {{ __('frontend.public_quote.total') }}: {{ $money($quote->total) }}
        </div>

        @if ($quote->notes)
        <div style="background: #f8fafc; padding: 15px; border-radius: 10px; margin-top: 20px;">
            <strong>{{ __('frontend.public_quote.notes') }}:</strong><br>{!! nl2br(e($quote->notes)) !!}
        </div>
        @endif
    </div>

    <div class="quote-actions">
        @if (in_array($quote->status, ['sent', 'viewed', 'draft', 'pending', 'active', 'negotiating']))
            <form method="POST" action="{{ route('quote.accept', ['token' => $token]) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-accept" onclick="return confirm(@js(__('frontend.public_quote.confirm_accept')))">{{ __('frontend.public_quote.accept') }}</button>
            </form>
            <button type="button" class="btn btn-reject" onclick="document.getElementById('reject-form').style.display='block'">{{ __('frontend.public_quote.reject') }}</button>
            <button type="button" class="btn btn-negotiate" onclick="document.getElementById('negotiate-form').style.display='block'">{{ __('frontend.public_quote.negotiate') }}</button>

            <div id="reject-form" class="quote-answer-form">
                <form method="POST" action="{{ route('quote.reject', ['token' => $token]) }}">
                    @csrf
                    <textarea name="reason" rows="3" placeholder="{{ __('frontend.public_quote.reject_reason') }}"></textarea>
                    <button type="submit" class="btn btn-reject">{{ __('frontend.public_quote.send_reject') }}</button>
                </form>
            </div>
            <div id="negotiate-form" class="quote-answer-form">
                <form method="POST" action="{{ route('quote.negotiate', ['token' => $token]) }}">
                    @csrf
                    <textarea name="message" rows="3" placeholder="{{ __('frontend.public_quote.negotiate_placeholder') }}" required></textarea>
                    <button type="submit" class="btn btn-negotiate">{{ __('frontend.public_quote.send_negotiation') }}</button>
                </form>
            </div>
        @elseif (in_array($quote->status, ['accepted', 'under_review', 'in_execution', 'completed']))
            <p style="color: #065f46; font-weight: bold;">{{ __('frontend.public_quote.accepted') }}</p>
        @elseif ($quote->status === 'rejected')
            <p style="color: #991b1b;">{{ __('frontend.public_quote.rejected') }}</p>
        @endif
    </div>
</div>
@endsection
