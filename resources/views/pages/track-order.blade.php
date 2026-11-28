@extends('layouts.app')

@section('title', __('frontend.track_order.title') . ' | AZ Aluminium')
@section('meta_description', __('frontend.track_order.meta_desc'))

@push('styles')
<style>
.track-hero {
  background: linear-gradient(135deg, #0a1929 0%, #1a365d 50%, #0a1929 100%);
  padding: 100px 0 80px;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.track-hero::before {
  content: ""; position: absolute; inset: 0;
  background-image: radial-gradient(circle at 25% 50%, rgba(255,107,0,0.08) 0%, transparent 50%),
    radial-gradient(circle at 75% 50%, rgba(0,150,200,0.06) 0%, transparent 50%);
  pointer-events: none;
}
.track-hero h1 { color: #fff; font-size: 42px; font-weight: 800; margin-bottom: 16px; }
.track-hero p { color: rgba(255,255,255,0.7); max-width: 560px; margin: 0 auto; font-size: 17px; }
.track-hero .hero-icon { font-size: 64px; color: var(--cta-orange); margin-bottom: 20px; opacity: 0.8; }
.track-form-section { padding: 80px 0; }
.track-form-card {
  max-width: 640px;
  margin: 0 auto;
  background: #fff;
  border-radius: 24px;
  padding: 48px 40px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.05);
  border: 1px solid #edf2f7;
  position: relative;
  z-index: 2;
  margin-top: -50px;
}
.track-form-card .form-label { font-weight: 600; color: var(--primary-blue); font-size: 14px; }
.track-form-card .form-control {
  border-radius: 12px; padding: 14px 18px; border: 2px solid #e2e8f0;
  font-size: 15px; transition: 0.3s;
}
.track-form-card .form-control:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08); }
.track-form-card .btn-track {
  width: 100%; padding: 16px; border-radius: 14px; font-weight: 600; font-size: 16px;
  background: var(--primary-blue); color: #fff; border: none; transition: 0.3s;
}
.track-form-card .btn-track:hover { background: #15304a; transform: translateY(-2px); }
.track-result { padding: 0 0 80px; display: none; }
.track-result.show { display: block; }
.track-result .status-card {
  background: #fff; border-radius: 24px; padding: 40px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #edf2f7;
}
.track-result .order-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 32px; }
.track-result .order-header h4 { font-weight: 700; color: var(--primary-blue); margin: 0; }
.track-result .order-header .order-badge { padding: 8px 20px; border-radius: 50px; font-size: 13px; font-weight: 600; }
.track-result .order-header .badge-pending { background: #fef3cd; color: #856404; }
.track-result .order-header .badge-processing { background: #cce5ff; color: #004085; }
.track-result .order-header .badge-completed { background: #d4edda; color: #155724; }
.track-result .order-header .badge-cancelled { background: #f8d7da; color: #721c24; }
.track-result .badge-shipped { background: #e8daef; color: #6c3483; }
.timeline { position: relative; padding: 0; margin: 0; }
.timeline::before {
  content: ""; position: absolute; left: 23px; top: 12px; bottom: 12px;
  width: 2px; background: #e2e8f0;
}
.timeline-item { display: flex; gap: 20px; padding: 18px 0; position: relative; }
.timeline-item .tl-dot {
  width: 48px; height: 48px; min-width: 48px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; color: #fff; z-index: 1; position: relative;
}
.timeline-item .tl-dot.done { background: var(--primary-blue); }
.timeline-item .tl-dot.active { background: var(--cta-orange); box-shadow: 0 0 0 6px rgba(255,107,0,0.15); }
.timeline-item .tl-dot.pending { background: #e2e8f0; color: #94a3b8; }
.timeline-item .tl-content { flex: 1; padding-top: 4px; }
.timeline-item .tl-content h6 { font-weight: 600; color: var(--primary-blue); margin-bottom: 4px; font-size: 15px; }
.timeline-item .tl-content p { font-size: 13px; color: var(--header-gray); margin: 0; }
.timeline-item .tl-content .tl-date { font-size: 12px; color: #94a3b8; margin-top: 4px; }
.order-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 32px; padding-top: 32px; border-top: 1px solid #edf2f7; }
.order-details-grid .od-item label { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
.order-details-grid .od-item p { font-size: 15px; color: var(--primary-blue); font-weight: 500; margin: 4px 0 0; }
.no-result { text-align: center; padding: 40px; color: var(--header-gray); }
.no-result i { font-size: 48px; color: #e2e8f0; margin-bottom: 16px; }
.no-result h5 { color: var(--primary-blue); margin-bottom: 8px; }
@media (max-width: 768px) {
  .track-hero h1 { font-size: 28px; }
  .track-hero { padding: 70px 0 50px; }
  .track-form-card { padding: 32px 24px; margin-top: -30px; }
  .order-details-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<section class="track-hero">
  <div class="container">
    <div class="hero-icon"><i class="fa-solid fa-truck"></i></div>
    <h1>{{ __('frontend.track_order.title') }}</h1>
    <p>{{ __('frontend.track_order.subtitle') }}</p>
  </div>
</section>

<section class="track-form-section">
  <div class="container">
    <div class="track-form-card">
      <form action="{{ route('track-order') }}" method="GET">
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.track_order.order_reference') }}</label>
            <input type="text" class="form-control" name="reference" value="{{ old('reference', $reference) }}" placeholder="{{ __('frontend.track_order.order_placeholder') }}" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.quote_status.email') }}</label>
            <input type="email" class="form-control" name="email" value="{{ request('email') }}" placeholder="name@example.com" required />
          </div>
        </div>
        <button type="submit" class="btn-track mt-4"><i class="fa-solid fa-magnifying-glass me-2"></i>{{ __('frontend.track_order.track_button') }}</button>
      </form>
    </div>
  </div>
</section>

@if($reference)
<section class="track-result show">
  <div class="container">
    <div class="status-card">
      @if($order)
      @php
      $badgeMap = ['pending' => 'badge-pending', 'processing' => 'badge-processing', 'shipped' => 'badge-shipped', 'completed' => 'badge-completed', 'cancelled' => 'badge-cancelled'];
      $bc = $badgeMap[$order->status] ?? 'badge-pending';
      $tlSteps = [
        ['icon' => 'fa-solid fa-circle-check', 'title' => __('frontend.track_order.step_order_placed'), 'desc' => __('frontend.track_order.step_order_placed_desc'), 'key' => 'created_at'],
        ['icon' => 'fa-solid fa-cubes', 'title' => __('frontend.track_order.step_processing'), 'desc' => __('frontend.track_order.step_processing_desc'), 'key' => 'updated_at'],
        ['icon' => 'fa-solid fa-truck', 'title' => __('frontend.track_order.step_shipped'), 'desc' => __('frontend.track_order.step_shipped_desc'), 'key' => null],
        ['icon' => 'fa-solid fa-building', 'title' => __('frontend.track_order.step_ready'), 'desc' => __('frontend.track_order.step_ready_desc'), 'key' => null],
        ['icon' => 'fa-solid fa-circle-check', 'title' => __('frontend.track_order.step_completed'), 'desc' => __('frontend.track_order.step_completed_desc'), 'key' => null],
      ];
      $statusOrder = ['pending' => 0, 'processing' => 1, 'shipped' => 2, 'completed' => 4, 'cancelled' => -1];
      $idx = $statusOrder[$order->status] ?? 0;
      @endphp
      <div class="order-header">
        <div>
          <h4>Order #{{ $order->order_number }}</h4>
          <small style="color:var(--header-gray);">{{ __('frontend.track_order.placed_on') }} {{ $order->created_at->format('d M Y') }}</small>
        </div>
        <span class="order-badge {{ $bc }}">{{ ucfirst($order->status) }}</span>
      </div>
      @if($idx >= 0)
      <div class="timeline">
        @foreach($tlSteps as $i => $step)
        @php
        $dotClass = $i < $idx ? 'done' : ($i === $idx ? 'active' : 'pending');
        @endphp
        <div class="timeline-item">
          <div class="tl-dot {{ $dotClass }}"><i class="{{ $step['icon'] }}"></i></div>
          <div class="tl-content">
            <h6>{{ $step['title'] }}</h6>
            <p>{{ $step['desc'] }}</p>
          </div>
        </div>
        @endforeach
      </div>
      @endif
      <div class="order-details-grid">
        <div class="od-item">
          <label>{{ __('frontend.track_order.items') }}</label>
          <p>
            @foreach($order->items as $item)
            <span class="d-block"><strong>{{ $item->quantity ?? 1 }}x</strong> {{ $item->description ?? $item->product?->name ?? 'Product' }}</span>
            @endforeach
          </p>
        </div>
        <div class="od-item">
          <label>{{ __('frontend.track_order.total_amount') }}</label>
          <p style="font-size:20px;font-weight:700;">€{{ number_format($order->total ?? $order->items->sum(fn($i) => ($i->unit_price ?? 0) * ($i->quantity ?? 1)), 2) }}</p>
        </div>
      </div>
      @else
      <div class="no-result">
        <i class="fa-solid fa-circle-question"></i>
        <h5>{{ __('frontend.track_order.not_found_title') }}</h5>
        <p>{{ __('frontend.track_order.not_found_text') }} <strong>{{ $reference }}</strong>. {{ __('frontend.track_order.not_found_check') }} <a href="{{ route('contact') }}" style="color:var(--cta-orange);">{{ __('frontend.track_order.contact_support') }}</a>.</p>
      </div>
      @endif
    </div>
  </div>
</section>
@endif
@endsection
