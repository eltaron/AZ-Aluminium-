@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'AZ Aluminium | About Us'))
@section('meta_description', $page->meta_description ?? 'Learn about AZ Aluminium — precision engineering for doors, windows, verandas, pergolas, and facade systems across Germany, Belgium, and the Netherlands.')
@section('og_title', $page?->meta_title ?: 'AZ Aluminium | About Us')
@section('og_description', $page->meta_description ?? 'Learn about AZ Aluminium — precision engineering for doors, windows, verandas, pergolas, and facade systems.')

@push('styles')
<style>
.about-header-section {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 120px 0 80px;
    color: white;
    position: relative;
    overflow: hidden;
}
.about-header-section::before {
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
.about-header-section .breadcrumb-custom {
    font-size: 14px;
    letter-spacing: 1px;
    margin-bottom: 30px;
}
.about-header-section .breadcrumb-custom a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: 0.3s;
}
.about-header-section .breadcrumb-custom a:hover {
    color: #fff;
}
.about-header-section .breadcrumb-custom span {
    color: #fff;
    font-weight: 600;
}
.about-header-section h1 {
    font-size: 56px;
    font-weight: 700;
    line-height: 1.1;
}
.about-header-section .header-accent-txt {
    position: absolute;
    right: -20px;
    top: 20px;
    font-size: 200px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.03);
    line-height: 1;
    pointer-events: none;
    user-select: none;
    letter-spacing: 10px;
}
.about-header-section .floating-badge {
    border-style: dashed !important;
    border-color: rgba(255, 255, 255, 0.2) !important;
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    transition: 0.4s;
}
.about-header-section .floating-badge:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: scale(1.03);
}
.about-story-section {
    padding: 100px 0;
    background: #fff;
    position: relative;
}
.about-story-section .story-img-wrapper {
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
    position: relative;
}
.about-story-section .story-img-wrapper::after {
    content: "";
    position: absolute;
    bottom: -20px;
    right: -20px;
    width: 120px;
    height: 120px;
    background: var(--cta-orange);
    border-radius: 20px;
    z-index: -1;
    opacity: 0.2;
}
.about-story-section .story-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.about-story-section .story-tag {
    display: inline-block;
    background: var(--cta-orange);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 2px;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 15px;
    text-transform: uppercase;
}
.about-story-section .story-title {
    font-size: 40px;
    font-weight: 700;
    color: var(--primary-blue);
    line-height: 1.2;
    margin-bottom: 10px;
}
.about-story-section .story-sub {
    font-size: 18px;
    font-weight: 300;
    color: var(--header-gray);
    margin-bottom: 30px;
}
.about-services-section {
    padding: 100px 0;
    background: #f8fafc;
    position: relative;
    overflow: hidden;
}
.about-services-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: linear-gradient(var(--primary-blue) 0.5px, transparent 0.5px),
        linear-gradient(90deg, var(--primary-blue) 0.5px, transparent 0.5px);
    background-size: 60px 60px;
    opacity: 0.03;
    pointer-events: none;
}
.service-card {
    padding: 35px 25px;
    background: #fff;
    border-radius: 20px;
    text-align: center;
    transition: all 0.4s ease;
    height: 100%;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.04);
    border: 1px solid #edf2f7;
    position: relative;
    overflow: hidden;
}
.service-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--cta-orange);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}
.service-card:hover::before {
    transform: scaleX(1);
}
.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
    border-color: transparent;
}
.service-card .icon-box {
    width: 75px;
    height: 75px;
    background: #f1f4f9;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: var(--cta-orange);
    margin: 0 auto 22px;
    transition: 0.4s;
}
.service-card:hover .icon-box {
    background: var(--cta-orange);
    color: #fff;
    transform: rotateY(360deg);
}
.service-card h5 {
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 12px;
    font-size: 18px;
}
.service-card p {
    font-size: 14px;
    color: var(--header-gray);
    margin-bottom: 0;
    line-height: 1.7;
}
.countries-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #f1f4f9;
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 600;
    color: var(--primary-blue);
    margin: 0 8px 12px 0;
    font-size: 15px;
    transition: 0.3s;
    border: 1px solid transparent;
}
.countries-badge:hover {
    border-color: var(--cta-orange);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}
.countries-badge i {
    color: var(--cta-orange);
    font-size: 18px;
}
.about-stats-section {
    padding: 80px 0;
    background: var(--primary-blue);
    color: #fff;
    position: relative;
    overflow: hidden;
}
.about-stats-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(#ffffff08 1px, transparent 0);
    background-size: 40px 40px;
    pointer-events: none;
}
.stat-item {
    text-align: center;
    padding: 20px;
    position: relative;
    z-index: 1;
}
.stat-item .stat-num {
    font-size: 52px;
    font-weight: 700;
    color: var(--footer-orange);
    display: block;
    line-height: 1;
    margin-bottom: 8px;
}
.stat-item .stat-label {
    font-size: 15px;
    opacity: 0.8;
    font-weight: 400;
    letter-spacing: 0.5px;
}
.stat-item .stat-icon {
    font-size: 28px;
    margin-bottom: 15px;
    opacity: 0.6;
}
.about-values-section {
    padding: 100px 0;
    background: #fff;
}
.value-item {
    display: flex;
    gap: 22px;
    margin-bottom: 40px;
    padding: 25px;
    border-radius: 16px;
    transition: 0.4s;
}
.value-item:hover {
    background: #f8fafc;
    transform: translateX(8px);
}
.value-item .v-icon {
    min-width: 60px;
    height: 60px;
    background: #f1f4f9;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--cta-orange);
    transition: 0.4s;
}
.value-item:hover .v-icon {
    background: var(--cta-orange);
    color: #fff;
}
.value-item h5 {
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 6px;
    font-size: 18px;
}
.value-item p {
    font-size: 14px;
    color: var(--header-gray);
    margin-bottom: 0;
    line-height: 1.7;
}
.about-cta-section {
    padding: 80px 0;
    background: #f8fafc;
}
.about-cta-section .cta-inner {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 70px 50px;
    border-radius: 24px;
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.about-cta-section .cta-inner::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(#ffffff0a 1px, transparent 0);
    background-size: 25px 25px;
    pointer-events: none;
}
.about-cta-section .cta-inner h2 {
    font-size: 38px;
    font-weight: 700;
    position: relative;
    z-index: 1;
}
.about-cta-section .cta-inner p {
    opacity: 0.8;
    max-width: 550px;
    margin: 15px auto 30px;
    position: relative;
    z-index: 1;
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
    .about-header-section {
        padding: 80px 0 50px;
    }
    .about-header-section h1 {
        font-size: 34px;
    }
    .about-header-section .header-accent-txt {
        font-size: 100px;
        right: -10px;
        top: 40px;
    }
    .about-story-section {
        padding: 60px 0;
    }
    .about-story-section .story-title {
        font-size: 30px;
    }
    .about-services-section {
        padding: 60px 0;
    }
    .stat-item .stat-num {
        font-size: 36px;
    }
    .about-cta-section .cta-inner {
        padding: 40px 25px;
    }
    .about-cta-section .cta-inner h2 {
        font-size: 28px;
    }
}
</style>
@endpush

@section('content')
<!-- Header Section -->
<section class="about-header-section">
    <div class="header-accent-txt">{{ __('frontend.static.pages_about.about') }}</div>
    <div class="container px-lg-5">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.about.title') }}</span>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.about.subtitle') }}</span>
                <h1>
                    {{ __('frontend.about.hero_title_1') }} <br />
                    <span style="color: var(--footer-orange)">{{ __('frontend.about.hero_title_2') }}</span>
                </h1>
                <p class="opacity-75 mt-3 fs-5" style="max-width: 600px">
                    {{ __('frontend.about.hero_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="floating-badge border">
                    <i class="fa-solid fa-award fs-1 mb-3 text-white-50"></i>
                    <h6 class="fw-bold mb-1">ISO 9001</h6>
                    <p class="small text-white-50 mb-0">{{ __('frontend.about.hero_badge') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="about-story-section">
    <div class="container px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <div class="story-img-wrapper">
                    <img
                        src="{{ $page?->getFirstMediaUrl('page_image') ?: 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1000' }}"
                        class="img-fluid"
                        alt="AZ Aluminium Project"
                    />
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5 reveal">
                <span class="story-tag">{{ $page?->title ?? 'Company Legacy' }}</span>
                <h2 class="story-title">{{ $page?->meta_title ?: 'Our Story' }}</h2>
                <div class="d-flex align-items-center mb-4">
                    <span class="decorative-line"></span>
                    <span class="decorative-dot"></span>
                </div>
                <div class="opacity-75 content-wrap">
                    {!! $page?->content ?? '<p>AZ Aluminium was founded to play a leading role in the aluminum sector. The company offers a wide range of solutions...</p>' !!}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="about-stats-section">
    <div class="container px-lg-5">
        <div class="row g-4">
            <div class="col-6 col-lg-3 reveal">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-calendar"></i></div>
                    <span class="stat-num">{{ $stats['years'] }}+</span>
                    <span class="stat-label">{{ __('frontend.about.stats_years') }}</span>
                </div>
            </div>
            <div class="col-6 col-lg-3 reveal">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-globe"></i></div>
                    <span class="stat-num">3</span>
                    <span class="stat-label">{{ __('frontend.static.pages_about.countries_served') }}</span>
                </div>
            </div>
            <div class="col-6 col-lg-3 reveal">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-check-circle"></i></div>
                    <span class="stat-num">{{ $stats['projects'] }}+</span>
                    <span class="stat-label">{{ __('frontend.about.stats_projects') }}</span>
                </div>
            </div>
            <div class="col-6 col-lg-3 reveal">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                    <span class="stat-num">{{ $stats['products'] }}+</span>
                    <span class="stat-label">{{ __('frontend.about.stats_products') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="about-services-section">
    <div class="container px-lg-5">
        <div class="text-center mb-5 reveal">
            <span class="section-subtitle">{{ __('frontend.static.pages_about.what_we_do') }}</span>
            <h2 class="section-main-title">{{ __('frontend.static.pages_about.our_core_services') }}</h2>
            <div class="d-flex justify-content-center align-items-center mt-3">
                <span class="decorative-line"></span>
                <span class="decorative-dot"></span>
            </div>
        </div>

        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box">
                        <i class="fa-solid {{ $service->icon ?: 'fa-cog' }}"></i>
                    </div>
                    <h5>{{ $service->name }}</h5>
                    <p>{{ $service->description }}</p>
                </div>
            </div>
            @empty
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-tree"></i></div>
                    <h5>{{ __('frontend.static.pages_about.winter_gardens_verandas') }}</h5>
                    <p>Custom-designed glass verandas and winter gardens that seamlessly extend your living space into the outdoors with premium aluminium structures.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-umbrella"></i></div>
                    <h5>{{ __('frontend.static.pages_about.bioclimatic_pergolas') }}</h5>
                    <p>Smart pergolas with adjustable motorized louvers (0–135&deg;), offering optimal light control, airflow, and weather protection year-round.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-car"></i></div>
                    <h5>{{ __('frontend.static.pages_about.garage_doors') }}</h5>
                    <p>{{ __('frontend.static.pages_about.high_quality_insulated_garage_doors_engi') }}</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-door-open"></i></div>
                    <h5>{{ __('frontend.static.pages_about.automatic_doors') }}</h5>
                    <p>{{ __('frontend.static.pages_about.state_of_the_art_automatic_door_systems') }}</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-blind"></i></div>
                    <h5>{{ __('frontend.static.pages_about.roller_shutters') }}</h5>
                    <p>{{ __('frontend.static.pages_about.precision_engineered_roller_shutters_for') }}</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="icon-box"><i class="fa-solid fa-glasses"></i></div>
                    <h5>{{ __('frontend.static.pages_about.glass_wall_systems') }}</h5>
                    <p>{{ __('frontend.static.pages_about.ultra_slim_aluminium_framed_sliding_glas') }}</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="about-values-section">
    <div class="container px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal">
                <span class="section-subtitle">{{ __('frontend.static.pages_about.why_az') }}</span>
                <h2 class="section-main-title">
                    {{ __('frontend.static.pages_about.built_on_precision') }} <br />
                    {{ __('frontend.static.pages_about.trust') }}
                </h2>
                <div class="d-flex align-items-center mt-3 mb-4">
                    <span class="decorative-line"></span>
                    <span class="decorative-dot"></span>
                </div>
                <p class="opacity-75">
                    {{ __('frontend.static.pages_about.every_project_we_undertake_reflects_our') }}
                </p>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <div class="value-item reveal">
                    <div class="v-icon">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <div>
                        <h5>{{ __('frontend.about.values.quality') }}</h5>
                        <p>
                            {{ __('frontend.static.pages_about.high_grade_extruded_aluminium_6063_t6_wi') }}
                        </p>
                    </div>
                </div>
                <div class="value-item reveal">
                    <div class="v-icon">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <div>
                        <h5>{{ __('frontend.static.pages_about.sustainable_solutions') }}</h5>
                        <p>
                            {{ __('frontend.static.pages_about.energy_efficient_designs_with_recyclable') }}
                        </p>
                    </div>
                </div>
                <div class="value-item reveal">
                    <div class="v-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <div>
                        <h5>{{ __('frontend.about.values.customer') }}</h5>
                        <p>
                            {{ __('frontend.static.pages_about.personalised_service_from_initial_consul') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($testimonials->count() > 0)
<section class="about-testimonials-section" style="padding:80px 0;background:#f8fafc;">
  <div class="container px-lg-5">
    <div class="text-center mb-5 reveal">
      <span class="section-subtitle">{{ __('frontend.static.pages_about.testimonials') }}</span>
      <h2 class="section-main-title">{{ __('frontend.home.testimonials_title') }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-4">
      @foreach($testimonials as $testimonial)
      <div class="col-md-4 reveal">
        <div class="testimonial-card" style="background:#fff;border-radius:20px;padding:30px 25px;border:1px solid #edf2f7;height:100%;transition:.4s;">
          <div class="stars mb-3" style="color:var(--cta-orange);">
            @for($s = 0; $s < 5; $s++)
            <i class="fa{{ $s < $testimonial->rating ? 's' : 'r' }} fa-star"></i>
            @endfor
          </div>
          <p class="opacity-75 mb-4" style="font-size:14px;line-height:1.8;">"{{ $testimonial->content }}"</p>
          <div class="d-flex align-items-center gap-3 border-top pt-3">
            <div style="width:44px;height:44px;border-radius:50%;background:var(--primary-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ substr($testimonial->customer_name, 0, 1) }}</div>
            <div><strong style="font-size:14px;color:var(--primary-blue);">{{ $testimonial->customer_name }}</strong><br /><small class="text-muted">{{ $testimonial->company }}</small></div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($team->count() > 0)
<section class="about-team-section" style="padding:80px 0;background:#fff;">
  <div class="container px-lg-5">
    <div class="text-center mb-5 reveal">
      <span class="section-subtitle">{{ __('frontend.about.team_title') }}</span>
      <h2 class="section-main-title">{{ __('frontend.static.pages_about.meet_the_experts') }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-4">
      @foreach($team as $member)
      <div class="col-lg-3 col-md-6 reveal">
        <div class="team-card text-center" style="background:#f8fafc;border-radius:20px;padding:30px 20px;border:1px solid #edf2f7;height:100%;transition:.4s;">
          <div style="width:90px;height:90px;border-radius:50%;background:var(--primary-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;margin:0 auto 16px;">{{ substr($member->name, 0, 1) }}</div>
          <h5 style="font-weight:700;color:var(--primary-blue);margin-bottom:4px;">{{ $member->name }}</h5>
          <p class="text-muted small mb-2">{{ $member->position }}</p>
          @if($member->bio)<p class="opacity-75" style="font-size:13px;line-height:1.7;">{{ $member->bio }}</p>@endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- CTA Section -->
<section class="about-cta-section">
    <div class="container px-lg-5 reveal">
        <div class="cta-inner">
            <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.static.pages_about.let_s_work_together') }}</span>
            <h2>{{ __('frontend.static.pages_about.ready_to_start_your_project') }}</h2>
            <p>
                {{ __('frontend.static.pages_about.get_in_touch_with_our_team_for_a_persona') }}
            </p>
            <a href="{{ route('contact') }}" class="btn btn-quote btn-lg px-5 py-3">
                {{ __('frontend.common.contact_us') }} <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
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
        if (winTop + winHeight - 80 > elTop) {
            el.classList.add("active");
        }
    }
}
window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
</script>
@endpush
