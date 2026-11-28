@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'Contact Us') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? ('Get in touch with AZ Aluminium at ' . ($settings['site_phone'] ?? '+31 6 42035804') . ' or ' . ($settings['site_email'] ?? 'info@azaluminium.com') . '.'))

@push('styles')
<style>
.contact-header-section {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 120px 0 80px;
    color: white;
    position: relative;
    overflow: hidden;
}
.contact-header-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: radial-gradient(#ffffff0a 1px, transparent 0);
    background-size: 30px 30px;
    pointer-events: none;
}
.contact-header-section .breadcrumb-custom {
    font-size: 14px;
    letter-spacing: 1px;
    margin-bottom: 30px;
}
.contact-header-section .breadcrumb-custom a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: 0.3s;
}
.contact-header-section .breadcrumb-custom a:hover {
    color: #fff;
}
.contact-header-section .breadcrumb-custom span {
    color: #fff;
    font-weight: 600;
}
.contact-header-section h1 {
    font-size: 52px;
    font-weight: 700;
    line-height: 1.1;
}
.contact-header-section .header-accent-txt {
    position: absolute;
    right: -20px;
    top: 20px;
    font-size: 180px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.03);
    line-height: 1;
    pointer-events: none;
    user-select: none;
    letter-spacing: 10px;
}
.contact-info-section {
    padding: 100px 0 60px;
    background: #fff;
}
.contact-info-card {
    padding: 35px 25px;
    border-radius: 20px;
    text-align: center;
    transition: all 0.4s ease;
    height: 100%;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.04);
    border: 1px solid #edf2f7;
    background: #fff;
    position: relative;
    overflow: hidden;
}
.contact-info-card::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--cta-orange);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}
.contact-info-card:hover::before {
    transform: scaleX(1);
}
.contact-info-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    border-color: transparent;
}
.contact-info-card .ci-icon {
    width: 70px;
    height: 70px;
    background: #f1f4f9;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: var(--cta-orange);
    margin: 0 auto 20px;
    transition: 0.4s;
}
.contact-info-card:hover .ci-icon {
    background: var(--cta-orange);
    color: #fff;
    transform: scale(1.1);
}
.contact-info-card h5 {
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 8px;
}
.contact-info-card a,
.contact-info-card p {
    color: var(--header-gray);
    text-decoration: none;
    font-size: 16px;
    margin-bottom: 0;
    transition: 0.3s;
}
.contact-info-card a:hover {
    color: var(--cta-orange);
}
.contact-form-section {
    padding: 60px 0 100px;
    background: #f8fafc;
}
.contact-form-section .form-wrapper {
    background: #fff;
    padding: 50px;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
    border: 1px solid #edf2f7;
}
.contact-form-section .form-label-custom {
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--primary-blue);
    margin-bottom: 8px;
}
.contact-form-section .form-input-custom {
    width: 100%;
    padding: 14px 18px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 15px;
    transition: 0.3s;
    background: #fafbfc;
    outline: none;
}
.contact-form-section .form-input-custom:focus {
    border-color: var(--cta-orange);
    box-shadow: 0 0 0 3px rgba(165, 61, 0, 0.1);
    background: #fff;
}
.contact-form-section textarea.form-input-custom {
    resize: vertical;
    min-height: 140px;
}
.contact-location-section {
    padding: 80px 0;
    background: #fff;
}
.location-card {
    display: flex;
    gap: 20px;
    padding: 25px;
    border-radius: 16px;
    background: #f8fafc;
    margin-bottom: 20px;
    transition: 0.4s;
    border: 1px solid #edf2f7;
}
.location-card:hover {
    background: #fff;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transform: translateX(5px);
}
.location-card .lc-icon {
    min-width: 50px;
    height: 50px;
    background: var(--primary-blue);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #fff;
}
.location-card h6 {
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 4px;
}
.location-card p {
    font-size: 14px;
    color: var(--header-gray);
    margin-bottom: 0;
    line-height: 1.6;
}
.location-card a {
    color: var(--cta-orange);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
}
.location-card a:hover {
    text-decoration: underline;
}
.map-placeholder {
    width: 100%;
    height: 380px;
    border-radius: 20px;
    overflow: hidden;
    background: #f1f4f9;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: var(--header-gray);
    border: 1px solid #edf2f7;
}
.map-placeholder i {
    font-size: 48px;
    margin-bottom: 15px;
    color: var(--cta-orange);
    opacity: 0.5;
}
.section-subtitle {
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: var(--cta-orange);
    display: block;
    margin-bottom: 8px;
}
.reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: all 1s cubic-bezier(0.17, 0.67, 0.83, 0.67);
}
.reveal.active {
    opacity: 1;
    transform: translateY(0);
}
@media (max-width: 991px) {
    .contact-header-section {
        padding: 80px 0 50px;
    }
    .contact-header-section h1 {
        font-size: 34px;
    }
    .contact-header-section .header-accent-txt {
        font-size: 100px;
        right: -10px;
        top: 40px;
    }
    .contact-info-section {
        padding: 60px 0 30px;
    }
    .contact-form-section {
        padding: 30px 0 60px;
    }
    .contact-form-section .form-wrapper {
        padding: 30px 20px;
    }
}
</style>
@endpush

@section('content')
<!-- Header Section -->
<section class="contact-header-section">
    <div class="header-accent-txt">{{ __('frontend.static.pages_contact.contact') }}</div>
    <div class="container px-lg-5">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.contact.title') }}</span>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.contact.hero_subtitle') }}</span>
                <h1>
                    {{ __('frontend.contact.hero_title_1') }} <br />
                    <span style="color: var(--footer-orange)">{{ __('frontend.contact.hero_title_2') }}</span>
                </h1>
                <p class="opacity-75 mt-3 fs-5" style="max-width: 580px">
                    {{ __('frontend.contact.hero_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="border rounded-4 p-4" style="border-style: dashed !important; border-color: rgba(255, 255, 255, 0.2) !important;">
                    <i class="fa-solid fa-headset fs-1 mb-3 text-white-50"></i>
                    <h6 class="fw-bold mb-1">{{ __('frontend.contact.hero_badge_title') }}</h6>
                    <p class="small text-white-50 mb-0">{{ __('frontend.contact.hero_badge_text') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{!! $page->content ?? '' !!}

<!-- Contact Info Cards -->
<section class="contact-info-section">
    <div class="container px-lg-5">
        <div class="row g-4">
            <div class="col-md-3 reveal">
                <div class="contact-info-card">
                    <div class="ci-icon">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h5>WhatsApp</h5>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '31642035804') }}" target="_blank">{{ $settings['whatsapp_number'] ?? '+31 6 42035804' }}</a>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="contact-info-card">
                    <div class="ci-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <h5>{{ __('frontend.static.pages_contact.email') }}</h5>
                    <a href="mailto:{{ $settings['site_email'] ?? 'info@azaluminium.com' }}">{{ $settings['site_email'] ?? 'info@azaluminium.com' }}</a>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="contact-info-card">
                    <div class="ci-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h5>{{ __('frontend.static.pages_contact.phone') }}</h5>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['site_phone'] ?? '+31642035804') }}">{{ $settings['site_phone'] ?? '+31 6 42035804' }}</a>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="contact-info-card">
                    <div class="ci-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h5>{{ __('frontend.static.pages_contact.office') }}</h5>
                    <p>{{ $settings['site_address'] ?? 'Amsterdam, Netherlands' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Form + Location -->
<section class="contact-form-section">
    <div class="container px-lg-5">
        <div class="row g-5">
            <div class="col-lg-7 reveal">
                <div class="form-wrapper">
                    <span class="section-subtitle">{{ __('frontend.contact.get_in_touch') }}</span>
                    <h2 class="section-main-title mb-1">{{ __('frontend.contact.form_title') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.contact.form_desc') }}</p>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="post">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">{{ __('frontend.contact.name') }}</label>
                                <input type="text" name="name" class="form-input-custom" value="{{ old('name') }}" placeholder="{{ __('frontend.contact.name_placeholder') }}" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">{{ __('frontend.contact.email') }}</label>
                                <input type="email" name="email" class="form-input-custom" value="{{ old('email') }}" placeholder="name@company.com" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">{{ __('frontend.contact.phone') }}</label>
                                <input type="tel" name="phone" class="form-input-custom" value="{{ old('phone') }}" placeholder="+31 6 -- --- --" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">{{ __('frontend.contact.subject') }}</label>
                                <input type="text" name="subject" class="form-input-custom" value="{{ old('subject') }}" placeholder="{{ __('frontend.contact.subject_placeholder') }}" />
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">{{ __('frontend.contact.message') }}</label>
                                <textarea name="message" class="form-input-custom" placeholder="{{ __('frontend.contact.message_placeholder') }}" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-quote px-5 py-3">
                                    {{ __('frontend.contact.submit') }}
                                    <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 reveal">
                <div class="map-placeholder mb-4">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <h6 class="fw-bold">{{ __('frontend.static.pages_contact.amsterdam_office') }}</h6>
                    <p class="small text-muted mb-1">{{ __('frontend.static.pages_contact.precision_square_42') }}</p>
                    <p class="small text-muted mb-0">{{ __('frontend.static.pages_contact.nl_1011_amsterdam') }}</p>
                </div>

                <div class="location-card">
                    <div class="lc-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <h6>{{ __('frontend.contact.hours') }}</h6>
                        <p>{{ __('frontend.contact.hours_weekdays') }}<br />{{ __('frontend.contact.hours_saturday') }}</p>
                    </div>
                </div>

                <div class="location-card">
                    <div class="lc-icon">
                        <i class="fa-solid fa-reply-all"></i>
                    </div>
                    <div>
                        <h6>{{ __('frontend.static.pages_contact.quick_response') }}</h6>
                        <p>{{ __('frontend.static.pages_contact.we_typically_respond_to_whatsapp_and_ema') }}</p>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804' }}" target="_blank" class="btn btn-quote px-4 py-2" style="background: #25d366; border-radius: 50px">
                        <i class="fa-brands fa-whatsapp me-2"></i> {{ __('frontend.static.pages_contact.chat_on_whatsapp') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function revealOnScroll() {
    const reveals = document.querySelectorAll(".reveal");
    for (let el of reveals) {
        const winTop = window.scrollY;
        const elTop = el.getBoundingClientRect().top + winTop;
        const winHeight = window.innerHeight;
        if (winTop + winHeight - 80 > elTop) el.classList.add("active");
    }
}
window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
</script>
@endpush
