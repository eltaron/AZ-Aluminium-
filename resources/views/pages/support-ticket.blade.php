@extends('layouts.app')

@section('title', __('frontend.support_ticket.title'))
@section('meta_description', __('frontend.support_ticket.meta_desc'))

@push('styles')
<style>
.ticket-hero {
  background: linear-gradient(135deg, #0a1929 0%, #1a365d 50%, #0a1929 100%);
  padding: 100px 0 80px;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.ticket-hero::before {
  content: ""; position: absolute; inset: 0;
  background-image: radial-gradient(circle at 25% 50%, rgba(255,107,0,0.08) 0%, transparent 50%),
    radial-gradient(circle at 75% 50%, rgba(0,150,200,0.06) 0%, transparent 50%);
  pointer-events: none;
}
.ticket-hero h1 { color: #fff; font-size: 42px; font-weight: 800; margin-bottom: 16px; }
.ticket-hero p { color: rgba(255,255,255,0.7); max-width: 560px; margin: 0 auto; font-size: 17px; }
.ticket-hero .hero-icon { font-size: 64px; color: var(--cta-orange); margin-bottom: 20px; opacity: 0.8; }
.ticket-form-section { padding: 80px 0; background: #f8fafc; }
.ticket-form-card {
  max-width: 720px; margin: 0 auto; background: #fff; border-radius: 24px;
  padding: 52px 44px; box-shadow: 0 10px 40px rgba(0,0,0,0.05);
  border: 1px solid #edf2f7;
}
.ticket-form-card .form-label { font-weight: 600; color: var(--primary-blue); font-size: 14px; }
.ticket-form-card .form-control, .ticket-form-card .form-select {
  border-radius: 12px; padding: 14px 18px; border: 2px solid #e2e8f0;
  font-size: 15px; transition: 0.3s;
}
.ticket-form-card .form-control:focus, .ticket-form-card .form-select:focus {
  border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(10,25,41,0.08);
}
.ticket-form-card textarea.form-control { min-height: 150px; resize: vertical; }
.ticket-form-card .btn-submit {
  width: 100%; padding: 16px; border-radius: 14px; font-weight: 600; font-size: 16px;
  background: var(--primary-blue); color: #fff; border: none; transition: 0.3s;
}
.ticket-form-card .btn-submit:hover { background: #15304a; transform: translateY(-2px); }
.priority-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 14px; border-radius: 50px; font-size: 12px; font-weight: 600; }
.priority-low { background: #d4edda; color: #155724; }
.priority-medium { background: #fff3cd; color: #856404; }
.priority-high { background: #f8d7da; color: #721c24; }
.priority-urgent { background: #721c24; color: #fff; }
.priority-selector { display: flex; gap: 10px; flex-wrap: wrap; }
.priority-selector .prio-btn {
  padding: 10px 22px; border-radius: 50px; border: 2px solid #e2e8f0;
  background: #fff; font-size: 14px; font-weight: 500; cursor: pointer;
  transition: 0.3s; display: flex; align-items: center; gap: 8px;
}
.priority-selector .prio-btn:hover { border-color: var(--primary-blue); }
.priority-selector .prio-btn.selected { border-color: var(--primary-blue); background: var(--primary-blue); color: #fff; }
.priority-selector .prio-btn input { display: none; }
.success-box {
  text-align: center; padding: 60px 40px;
}
.success-box .s-icon { font-size: 72px; color: #38a169; margin-bottom: 20px; }
.success-box h3 { font-weight: 700; color: var(--primary-blue); margin-bottom: 12px; }
.success-box p { color: var(--header-gray); max-width: 450px; margin: 0 auto 8px; font-size: 15px; line-height: 1.7; }
.success-box .ticket-ref { font-size: 24px; font-weight: 800; color: var(--cta-orange); background: #fef5ed; padding: 12px 32px; border-radius: 14px; display: inline-block; margin: 16px 0 24px; }
.success-box .btn-cta { padding: 14px 40px; border-radius: 14px; font-weight: 600; background: var(--primary-blue); color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: 0.3s; }
.success-box .btn-cta:hover { background: #15304a; }
@media (max-width: 768px) {
  .ticket-hero h1 { font-size: 28px; }
  .ticket-hero { padding: 70px 0 50px; }
  .ticket-form-card { padding: 32px 24px; }
}
</style>
@endpush

@section('content')
<section class="ticket-hero">
  <div class="container">
    <div class="hero-icon"><i class="fa-solid fa-headset"></i></div>
    <h1>{{ __('frontend.support_ticket.hero_title') }}</h1>
    <p>{{ __('frontend.support_ticket.hero_desc') }}</p>
  </div>
</section>

<section class="ticket-form-section">
  <div class="container">
    <div class="ticket-form-card" id="ticketFormCard">
      @if (session('ticket_number'))
      <div class="success-box">
        <div class="s-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h3>{{ __('frontend.support_ticket.success') }}</h3>
        <p class="ticket-ref my-3">{{ session('ticket_number') }}</p>
        <a href="{{ route('home') }}" class="btn-cta mt-3"><i class="fa-solid fa-house me-2"></i>{{ __('frontend.nav.home') }}</a>
      </div>
      @else
      @if ($errors->any())
      <div class="alert alert-danger mb-4">
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
      @endif
      <form id="ticketForm" action="{{ route('ticket.submit') }}" method="POST" onsubmit="return submitTicket(event)">
        @csrf
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.support_ticket.name') }} <span style="color:#e53e3e;">*</span></label>
            <input type="text" class="form-control" id="tName" name="name" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.support_ticket.email') }} <span style="color:#e53e3e;">*</span></label>
            <input type="email" class="form-control" id="tEmail" name="email" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.support_ticket.phone') }}</label>
            <input type="tel" class="form-control" id="tPhone" name="phone" placeholder="+31 6 12345678" />
          </div>
          <div class="col-md-6">
            <label class="form-label">{{ __('frontend.support_ticket.reference') }}</label>
            <input type="text" class="form-control" id="tRef" name="reference" placeholder="{{ __('frontend.support_ticket.reference_placeholder') }}" />
          </div>
          <div class="col-12">
            <label class="form-label">{{ __('frontend.support_ticket.subject') }} <span style="color:#e53e3e;">*</span></label>
            <select class="form-select" id="tSubject" name="subject" required>
              <option value="">{{ __('frontend.support_ticket.select_topic') }}</option>
              <option value="product-issue">{{ __('frontend.support_ticket.subject_product_issue') }}</option>
              <option value="installation">{{ __('frontend.support_ticket.subject_installation') }}</option>
              <option value="warranty">{{ __('frontend.support_ticket.subject_warranty') }}</option>
              <option value="service">{{ __('frontend.support_ticket.subject_service') }}</option>
              <option value="order">{{ __('frontend.support_ticket.subject_order') }}</option>
              <option value="billing">{{ __('frontend.support_ticket.subject_billing') }}</option>
              <option value="other">{{ __('frontend.support_ticket.subject_other') }}</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">{{ __('frontend.support_ticket.priority') }} <span style="color:#e53e3e;">*</span></label>
            <div class="priority-selector" id="priorityGroup">
              <label class="prio-btn selected" data-value="low">
                <input type="radio" name="priority" value="low" checked />
                <i class="fa-solid fa-circle" style="color:#38a169;"></i> {{ __('frontend.support_ticket.low') }}
              </label>
              <label class="prio-btn" data-value="medium">
                <input type="radio" name="priority" value="medium" />
                <i class="fa-solid fa-circle-exclamation" style="color:#d69e2e;"></i> {{ __('frontend.support_ticket.medium') }}
              </label>
              <label class="prio-btn" data-value="high">
                <input type="radio" name="priority" value="high" />
                <i class="fa-solid fa-circle-exclamation" style="color:#e53e3e;"></i> {{ __('frontend.support_ticket.high') }}
              </label>
              <label class="prio-btn" data-value="urgent">
                <input type="radio" name="priority" value="urgent" />
                <i class="fa-solid fa-bolt" style="color:#e53e3e;"></i> {{ __('frontend.support_ticket.urgent') }}
              </label>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label">{{ __('frontend.support_ticket.message') }} <span style="color:#e53e3e;">*</span></label>
            <textarea class="form-control" id="tMessage" name="message" required placeholder="{{ __('frontend.support_ticket.message_placeholder') }}"></textarea>
          </div>
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="tConsent" required style="border:2px solid #e2e8f0;border-radius:4px;" />
              <label class="form-check-label" for="tConsent" style="font-size:13px;color:var(--header-gray);">
                {!! __('frontend.support_ticket.consent') !!} <a href="{{ route('privacy-policy') }}" style="color:var(--cta-orange);">{{ __('frontend.support_ticket.privacy_policy') }}</a>.
              </label>
            </div>
          </div>
        </div>
        <button type="submit" class="btn-submit mt-4"><i class="fa-solid fa-paper-plane me-2"></i>{{ __('frontend.support_ticket.submit') }}</button>
      </form>
      @endif
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.prio-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.prio-btn').forEach(b => b.classList.remove('selected'));
    this.classList.add('selected');
    this.querySelector('input[type="radio"]').checked = true;
  });
});

function submitTicket(e) {
  return true;
}
</script>
@endpush
