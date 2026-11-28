@extends('layouts.app')

@section('title', __('frontend.track_order.title') . ' | AZ Aluminium')
@section('meta_description', __('frontend.track_order.meta_desc'))

@push('styles')
<style>
  .qs-hero { background: linear-gradient(160deg, var(--primary-blue) 0%, #0d1f30 100%); padding: 80px 0 100px; position: relative; overflow: hidden; }
  .qs-hero::before { content: ''; position: absolute; top: -30%; right: -8%; width: 600px; height: 600px; border-radius: 50%; background: radial-gradient(circle, rgba(249,115,22,.06) 0%, transparent 70%); }
  .qs-hero::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,.06), transparent); }
  .qs-hero .bread-cr { font-size: 12px; letter-spacing: 1px; margin-bottom: 20px; }
  .qs-hero .bread-cr a { color: rgba(255,255,255,.45); text-decoration: none; transition: .3s; }
  .qs-hero .bread-cr a:hover { color: #fff; }
  .qs-hero .bread-cr span { color: rgba(255,255,255,.8); font-weight: 500; }
  .qs-hero h1 { color: #fff; font-weight: 700; font-size: 42px; margin: 0 0 8px; }
  .qs-hero p { color: rgba(255,255,255,.6); max-width: 480px; font-size: 15px; margin: 0; }
  .qs-hero .hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(249,115,22,.12); border: 1px solid rgba(249,115,22,.2); color: var(--footer-orange); padding: 4px 14px; border-radius: 50px; font-size: 11px; font-weight: 600; margin-bottom: 18px; }
  .qs-body { background: #f8fafc; padding: 0 0 80px; }
  .qs-form-card { max-width: 600px; margin: -60px auto 0; background: #fff; border-radius: 20px; padding: 40px 40px 36px; box-shadow: 0 12px 40px rgba(0,0,0,.05); border: 1px solid #e2e8f0; position: relative; z-index: 2; }
  .qs-form-card .qs-form-icon { width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, var(--primary-blue) 0%, #0d1f30 100%); display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fff; margin-bottom: 18px; }
  .qs-form-card h5 { font-weight: 700; color: var(--primary-blue); font-size: 18px; margin-bottom: 4px; }
  .qs-form-card .qs-form-desc { font-size: 13px; color: #94a3b8; margin-bottom: 22px; }
  .qs-form-card .input-group-c { margin-bottom: 16px; }
  .qs-form-card .input-group-c label { font-size: 12px; font-weight: 600; color: var(--primary-blue); display: block; margin-bottom: 5px; }
  .qs-form-card .input-group-c input { width: 100%; padding: 12px 16px; border-radius: 12px; border: 2px solid #e2e8f0; font-size: 14px; outline: none; font-family: inherit; transition: .2s; }
  .qs-form-card .input-group-c input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(27,64,94,.06); }
  .qs-form-card .input-group-c .input-hint { font-size: 11px; color: #94a3b8; margin-top: 4px; }
  .qs-form-card .btn-track { width: 100%; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 14px; background: var(--primary-blue); color: #fff; border: none; transition: all .3s; font-family: inherit; display: flex; align-items: center; justify-content: center; gap: 10px; }
  .qs-form-card .btn-track:hover { background: #0a1929; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(27,64,94,.15); }
  .qs-result { max-width: 860px; margin: 36px auto 0; display: none; }
  .qs-result.show { display: block; }
  .result-card { background: #fff; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 12px 40px rgba(0,0,0,.04); }
  .rc-head { padding: 28px 36px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; }
  .rc-head .rc-ref-wrap { display: flex; align-items: center; gap: 12px; }
  .rc-head .rc-ref-wrap .rc-avatar { width: 44px; height: 44px; border-radius: 12px; background: var(--primary-blue); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; }
  .rc-head .rc-ref-wrap .rc-meta h6 { font-size: 16px; font-weight: 700; color: var(--primary-blue); margin: 0; }
  .rc-head .rc-ref-wrap .rc-meta span { font-size: 12px; color: #94a3b8; }
  .rc-badge { padding: 6px 20px; border-radius: 50px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
  .rc-badge.sent { background: #cce5ff; color: #004085; }
  .rc-badge.accepted { background: #d4edda; color: #155724; }
  .rc-badge.negotiating { background: #fff3cd; color: #856404; }
  .rc-badge.rejected { background: #f8d7da; color: #721c24; }
  .rc-badge.completed { background: #d1e7dd; color: #0f5e3a; }
  .rc-steps-wrap { padding: 32px 36px 28px; border-bottom: 1px solid #f1f5f9; }
  .rc-steps { display: flex; justify-content: space-between; align-items: flex-start; position: relative; padding: 0 10px; }
  .rc-steps::before { content: ''; position: absolute; left: 60px; right: 60px; top: 26px; height: 3px; background: #e2e8f0; z-index: 0; border-radius: 3px; }
  .rc-steps .rs-step { text-align: center; flex: 1; position: relative; z-index: 1; }
  .rc-steps .rs-step .rs-icon { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; font-size: 16px; transition: .4s; position: relative; }
  .rc-steps .rs-step .rs-icon.done { background: var(--primary-blue); color: #fff; box-shadow: 0 4px 12px rgba(27,64,94,.2); }
  .rc-steps .rs-step .rs-icon.active { background: var(--cta-orange); color: #fff; box-shadow: 0 0 0 6px rgba(165,61,0,.12), 0 4px 12px rgba(165,61,0,.2); animation: pulse-dot 2s infinite; }
  .rc-steps .rs-step .rs-icon.pending { background: #f1f5f9; color: #cbd5e1; }
  @keyframes pulse-dot { 0% { box-shadow: 0 0 0 0 rgba(165,61,0,.25); } 70% { box-shadow: 0 0 0 12px rgba(165,61,0,0); } 100% { box-shadow: 0 0 0 0 rgba(165,61,0,0); } }
  .rc-body { padding: 28px 36px 32px; }
  .rc-items { margin-bottom: 24px; }
  .rc-items .rci-header { display: grid; grid-template-columns: 1fr 80px 100px; gap: 12px; padding: 10px 0; font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; border-bottom: 2px solid #f1f5f9; }
  .rc-items .rci-header span:last-child { text-align: right; }
  .rc-items .rci-row { display: grid; grid-template-columns: 1fr 80px 100px; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f8fafc; align-items: center; }
  .rc-items .rci-row .rci-name { font-size: 13px; color: var(--primary-blue); font-weight: 500; }
  .rc-items .rci-row .rci-qty { font-size: 13px; color: #94a3b8; }
  .rc-items .rci-row .rci-price { font-size: 13px; font-weight: 600; color: var(--primary-blue); text-align: right; }
  .rc-totals { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 20px 24px; background: #f8fafc; border-radius: 14px; margin-bottom: 24px; }
  .rc-totals .rct-item label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: .4px; font-weight: 600; display: block; margin-bottom: 2px; }
  .rc-totals .rct-item .rct-val { font-size: 18px; font-weight: 700; color: var(--primary-blue); }
  .rc-totals .rct-item .rct-val.discounted { color: var(--cta-orange); }
  .rc-totals .rct-item .rct-sub { font-size: 11px; color: #94a3b8; }
  .rc-actions { display: flex; gap: 10px; flex-wrap: wrap; }
  .rc-actions a { padding: 12px 24px; border-radius: 12px; font-weight: 600; text-decoration: none; transition: .25s; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; font-family: inherit; }
  .rc-actions .btn-accept { background: #d4edda; color: #155724; }
  .rc-actions .btn-accept:hover { background: #c3e6cb; transform: translateY(-1px); }
  .rc-actions .btn-revise { background: #fff3cd; color: #856404; }
  .rc-actions .btn-revise:hover { background: #fde68a; transform: translateY(-1px); }
  .rc-actions .btn-contact { background: var(--primary-blue); color: #fff; }
  .rc-actions .btn-contact:hover { background: #0a1929; transform: translateY(-1px); }
  .qs-not-found { text-align: center; padding: 48px 24px; }
  .qs-not-found .nf-icon { width: 72px; height: 72px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 32px; color: #94a3b8; }
  .qs-not-found h5 { font-weight: 600; color: var(--primary-blue); margin-bottom: 6px; }
  .qs-not-found p { font-size: 13px; color: #94a3b8; max-width: 360px; margin: 0 auto; }
  .qs-not-found p a { color: var(--cta-orange); font-weight: 600; }
  @media (max-width: 991px) {
    .qs-hero { padding: 60px 0 80px; }
    .qs-hero h1 { font-size: 32px; }
    .qs-form-card { padding: 28px 24px; margin-top: -50px; }
    .rc-head { padding: 24px; }
    .rc-steps-wrap { padding: 24px; }
    .rc-body { padding: 24px; }
    .rc-steps { flex-wrap: wrap; gap: 8px; }
    .rc-steps::before { display: none; }
    .rc-steps .rs-step { flex: 0 0 calc(33.33% - 8px); }
  }
  @media (max-width: 576px) {
    .qs-hero { padding: 40px 0 60px; }
    .qs-hero h1 { font-size: 24px; }
    .qs-form-card { padding: 24px 20px; margin-top: -40px; }
    .rc-head { padding: 20px; }
    .rc-steps-wrap { padding: 20px; }
    .rc-body { padding: 20px; }
    .rc-steps .rs-step { flex: 0 0 calc(50% - 6px); }
    .rc-items .rci-header { grid-template-columns: 1fr 50px 70px; }
    .rc-items .rci-row { grid-template-columns: 1fr 50px 70px; }
    .rc-totals { grid-template-columns: 1fr; padding: 16px; }
    .rc-actions { flex-direction: column; }
    .rc-actions a { justify-content: center; }
  }
</style>
@endpush

@section('content')
<main>
  <section class="qs-hero">
    <div class="container px-lg-5">
      <div class="bread-cr"><a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.track_order.title') }}</span></div>
      <span class="hero-badge"><i class="fa-solid fa-clock"></i> {{ __('frontend.track_order.hero_badge') }}</span>
      <h1>{{ __('frontend.track_order.title') }}</h1>
      <p>{{ __('frontend.track_order.subtitle') }}</p>
    </div>
  </section>
  <section class="qs-body">
    <div class="container px-lg-5">
      <div class="qs-form-card">
        <div class="qs-form-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h5>{{ __('frontend.quote_status.find_quote') }}</h5>
        <p class="qs-form-desc">{{ __('frontend.quote_status.find_quote_desc') }}</p>
        <form action="{{ route('quote-status') }}" method="GET">
          <div class="input-group-c">
            <label>{{ __('frontend.quote_status.quote_reference') }}</label>
            <input type="text" name="number" value="{{ old('number', $number) }}" placeholder="{{ __('frontend.quote_status.quote_placeholder') }}" required />
            <span class="input-hint">{{ __('frontend.quote_status.quote_hint') }}</span>
          </div>
          <div class="input-group-c">
            <label>{{ __('frontend.quote_status.email') }}</label>
            <input type="email" name="email" value="{{ request('email') }}" placeholder="name@example.com" required />
            <span class="input-hint">{{ __('frontend.quote_status.email_hint') }}</span>
          </div>
          <button type="submit" class="btn-track"><i class="fa-solid fa-paper-plane"></i> {{ __('frontend.quote_status.check_status') }}</button>
        </form>
      </div>
      @if($number)
      <div class="qs-result show">
        <div class="result-card">
          @if($quote)
          @php
          $statusMap = ['draft' => ['badge' => __('frontend.quote_status.status_draft'), 'class' => 'sent'], 'pending' => ['badge' => __('frontend.customer.quotes.pending') ?? 'Pending', 'class' => 'sent'], 'active' => ['badge' => __('frontend.quote_status.status_active') ?? 'Active', 'class' => 'sent'], 'under_review' => ['badge' => __('frontend.quote_status.status_under_review') ?? 'Under Review', 'class' => 'viewed'], 'in_execution' => ['badge' => __('frontend.quote_status.status_in_execution') ?? 'In Execution', 'class' => 'accepted'], 'sent' => ['badge' => __('frontend.quote_status.status_sent'), 'class' => 'sent'], 'viewed' => ['badge' => __('frontend.quote_status.status_viewed'), 'class' => 'sent'], 'negotiating' => ['badge' => __('frontend.quote_status.status_negotiating'), 'class' => 'negotiating'], 'accepted' => ['badge' => __('frontend.quote_status.status_accepted'), 'class' => 'accepted'], 'rejected' => ['badge' => __('frontend.quote_status.status_rejected'), 'class' => 'rejected'], 'completed' => ['badge' => __('frontend.quote_status.status_completed'), 'class' => 'completed']];
          $sb = $statusMap[$quote->status] ?? ['badge' => ucfirst($quote->status), 'class' => 'sent'];
          $stepLabels = [__('frontend.quote_status.step_created'), __('frontend.quote_status.step_sent'), __('frontend.quote_status.step_viewed'), __('frontend.quote_status.step_reviewed'), __('frontend.quote_status.step_closed')];
          $stepIcons = ['fa-solid fa-file', 'fa-solid fa-paper-plane', 'fa-solid fa-eye', 'fa-solid fa-message', 'fa-solid fa-circle-check'];
          $stepStatuses = ['done', 'done', 'done', 'done', 'done'];
          $idx = array_search($quote->status, ['draft','pending','sent','active','under_review','viewed','negotiating','in_execution','accepted','completed','rejected']);
          if ($idx === false) $idx = 0;
          for ($i = 0; $i < 5; $i++) { $stepStatuses[$i] = $i < $idx ? 'done' : ($i === $idx ? 'active' : 'pending'); }
          if ($quote->status === 'rejected') $stepStatuses[4] = 'active';
          @endphp
          <div class="rc-head">
            <div class="rc-ref-wrap">
              <div class="rc-avatar"><i class="fa-solid fa-file-lines"></i></div>
              <div class="rc-meta">
                <h6>{{ __('frontend.public_quote.title', ['ref' => $quote->quote_number]) }}</h6>
                <span>{{ __('frontend.quote_status.issued') }}: {{ $quote->created_at->format('d M Y') }} @if($quote->valid_until) &middot; {{ __('frontend.quote_status.valid_until') }}: {{ \Carbon\Carbon::parse($quote->valid_until)->format('d M Y') }}@endif</span>
              </div>
            </div>
            <span class="rc-badge {{ $sb['class'] }}"><i class="fa-solid fa-circle"></i> {{ $sb['badge'] }}</span>
          </div>
          <div class="rc-steps-wrap">
            <div class="rc-steps">
              @for($i = 0; $i < 5; $i++)
              <div class="rs-step">
                <div class="rs-icon {{ $stepStatuses[$i] }}"><i class="{{ $stepIcons[$i] }}"></i></div>
                <label>{{ $stepLabels[$i] }}</label>
              </div>
              @endfor
            </div>
          </div>
          <div class="rc-body">
            @if($quote->items->count() > 0)
            <div class="rc-items">
              <div class="rci-header"><span>{{ __('frontend.quote_status.item') }}</span><span>{{ __('frontend.quote_status.qty') }}</span><span>{{ __('frontend.quote_status.amount') }}</span></div>
              @foreach($quote->items as $item)
              <div class="rci-row">
                <span class="rci-name">{{ $item->product_name ?: ($item->description ?: $item->product?->name) }}</span>
                <span class="rci-qty">×{{ $item->quantity ?? 1 }}</span>
                <span class="rci-price">€{{ number_format($item->unit_price ?? 0, 2) }}</span>
              </div>
              @endforeach
            </div>
            @endif
            <div class="rc-totals">
              <div class="rct-item"><label>{{ __('frontend.quote_status.total') }}</label><div class="rct-val">€{{ number_format($quote->total ?? $quote->items->sum(fn($i) => ($i->unit_price ?? 0) * ($i->quantity ?? 1)), 2) }}</div></div>
              <div class="rct-item"><label>{{ __('frontend.quote_status.status') }}</label><div class="rct-val" style="font-size:16px;">{{ $sb['badge'] }}</div></div>
            </div>
            <div class="rc-actions">
              @if(in_array($quote->status, ['sent', 'viewed', 'negotiating', 'active', 'under_review']))
              <a href="{{ route('contact') }}" class="btn-contact"><i class="fa-solid fa-headset"></i> {{ __('frontend.quote_status.talk_to_us') }}</a>
              @endif
            </div>
          </div>
          @else
          <div class="qs-not-found">
            <div class="nf-icon"><i class="fa-solid fa-circle-question"></i></div>
            <h5>{{ __('frontend.quote_status.not_found_title') }}</h5>
            <p>{{ __('frontend.quote_status.not_found_text') }} <strong>{{ $number }}</strong>. {{ __('frontend.quote_status.not_found_verify') }} <a href="{{ route('contact') }}">{{ __('frontend.quote_status.contact_team') }}</a> {{ __('frontend.quote_status.for_assistance') }}</p>
          </div>
          @endif
        </div>
      </div>
      @endif
    </div>
  </section>
</main>
@endsection

