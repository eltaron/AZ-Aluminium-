@extends('layouts.app')

@section('title', 'AZ Aluminium | Precision & Architectural Elegance')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/css/index.css') }}" />
<style>
.hero-section { min-height: 90vh; min-height: 90svh; display: flex; align-items: center; position: relative; overflow: hidden; background-size: cover; background-position: center; background-repeat: no-repeat; transition: background-image 0.8s ease; }
.hero-section::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(10,25,41,.85) 0%, rgba(10,25,41,.4) 60%, transparent 100%); z-index: 1; }
.hero-section::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 200px; background: linear-gradient(to top, #fff 0%, transparent 100%); z-index: 1; pointer-events: none; }
.hero-video-bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; display: none; }
.hero-section.video-active { background-image: none !important; }
.hero-section.video-active .hero-video-bg { display: block; }
.hero-content { max-width: 620px; position: relative; z-index: 2; }
.hero-content h1 { font-size: clamp(30px, 4.5vw, 52px); font-weight: 700; line-height: 1.15; color: #fff; margin-bottom: 16px; text-shadow: 0 2px 20px rgba(0,0,0,.3); overflow-wrap: break-word; }
.hero-content p { font-size: clamp(15px, 1.4vw, 16px); color: rgba(255,255,255,.85); line-height: 1.7; margin-bottom: 32px; text-shadow: 0 1px 8px rgba(0,0,0,.2); overflow-wrap: break-word; }
.hero-content .hero-tag { display: inline-block; padding: 6px 18px; border-radius: 50px; background: rgba(255,255,255,.15); backdrop-filter: blur(4px); color: #fff; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; border: 1px solid rgba(255,255,255,.2); }
.hero-content .btn { white-space: normal; }
.hero-side-nav { position: absolute; right: 40px; top: 50%; transform: translateY(-50%); display: flex; flex-direction: column; gap: 12px; z-index: 3; }
.hero-thumb { width: clamp(72px, 9vw, 110px); height: clamp(72px, 9vw, 110px); border-radius: 16px; overflow: hidden; cursor: pointer; position: relative; border: 2px solid rgba(255,255,255,.3); transition: .3s; padding: 0; background: transparent; backdrop-filter: none; }
.hero-thumb.active { border-color: #fff; box-shadow: 0 0 20px rgba(255,255,255,.25); transform: scale(1.05); }
.hero-thumb img { width: 100%; height: 100%; object-fit: cover; margin: 0; border-radius: 0; }
.hero-thumb span { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(10,25,41,.75); color: #fff; font-size: clamp(7px, 0.8vw, 9px); text-align: center; padding: 3px 0; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.hero-dots { position: absolute; bottom: 60px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px; z-index: 3; }
.hero-dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,.4); cursor: pointer; transition: .3s; border: none; padding: 0; }
.hero-dot.active { background: #fff; width: 28px; border-radius: 5px; }
@media (min-width: 1600px) { .hero-section { min-height: 82vh; } }
@media (max-width: 1199px) { .hero-content { max-width: 560px; } }
@media (max-width: 991px) {
  .hero-section { min-height: 72vh; min-height: 72svh; padding: 110px 0 90px; flex-direction: column; justify-content: center; }
  .hero-section .container-fluid { width: 100%; }
  .hero-content { max-width: 100%; margin: 0 auto; }
  .hero-content h1 { font-size: clamp(28px, 6vw, 38px); }
  .hero-side-nav { position: static; transform: none; flex-direction: row; justify-content: center; margin-top: 30px; gap: 10px; flex-wrap: nowrap; overflow-x: auto; width: 100%; padding-bottom: 8px; scrollbar-width: none; }
  .hero-side-nav::-webkit-scrollbar { display: none; }
  .hero-thumb { min-width: 0; flex-shrink: 0; }
  .hero-dots { position: static; transform: none; margin: 24px auto 0; }
  .hero-section::after { height: 120px; }
}
@media (max-width: 575px) {
  .hero-section { padding: 90px 0 70px; }
  .hero-content h1 { font-size: clamp(24px, 7vw, 32px); }
  .hero-content p { font-size: 14px; margin-bottom: 24px; }
  .hero-content .hero-tag { font-size: 11px; padding: 5px 14px; letter-spacing: .5px; }
  .hero-thumb { width: 60px; height: 60px; border-radius: 12px; }
  .hero-thumb span { font-size: 7px; }
  .hero-side-nav { gap: 10px; }
  .hero-dots { margin-top: 20px; }
}
@media (max-width: 380px) {
  .hero-section { padding: 84px 0 60px; }
  .hero-content h1 { font-size: 23px; }
  .hero-thumb { width: 50px; height: 50px; }
}
</style>
@endpush

@section('content')
@php
// content comes from the Homepage editor (App\Support\Homepage), with the translations as fallback
$h = fn ($key, $fallback = null) => \App\Support\Homepage::text($key) ?: (string) $fallback;
$showSection = fn ($key, $default = true) => \App\Support\Homepage::show($key);
@endphp
<section class="hero-section" id="hero" style="background-image:url('{{ $heroSlides->first()?->heroImageUrl() ?? '' }}');">
  @if($heroSlides->isNotEmpty())
  <video class="hero-video-bg" id="hero-video" playsinline autoplay muted loop
    @if($heroSlides->first()?->heroImageUrl()) poster="{{ $heroSlides->first()?->heroImageUrl() }}" @endif>
    @if($heroSlides->first()?->heroMediaType() === 'video' && $heroSlides->first()?->heroVideoUrl())
    <source src="{{ $heroSlides->first()?->heroVideoUrl() }}" type="video/mp4" />
    @endif
  </video>
  @endif
  <div class="container-fluid px-lg-5" style="position:relative;z-index:2;">
    <div class="hero-content">
      <span class="hero-tag" id="hero-tag">{{ $heroSlides->first()->tag ?? $h('hero_tag') }}</span>
      <h1 id="hero-title">{!! $heroSlides->first()->title ?? nl2br(e(str_ireplace(['<br>', '<br/>', '<br />'], PHP_EOL, $h('hero_default_title')))) !!}</h1>
      <p id="hero-desc">{{ $heroSlides->first()->description ?? $h('hero_default_desc') }}</p>
      <a href="{{ $heroSlides->first()?->btn_url ?? route('products') }}" class="btn btn-quote" id="hero-btn">{{ $heroSlides->first()?->btn_text ?: $h('hero_discover') }} <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>
  </div>
  <div class="hero-side-nav" id="thumbNav">
    @foreach($heroSlides as $i => $slide)
    <div class="hero-thumb {{ $i === 0 ? 'active' : '' }}" onclick="changeHero({{ $i }})">
      <img src="{{ $slide->heroImageUrl() }}" alt="" />
      <span>{{ $slide->subtitle ?? $slide->tag ?? 'Slide' }}</span>
    </div>
    @endforeach
  </div>
  <div class="hero-dots" id="heroDots">
    @foreach($heroSlides as $i => $slide)
    <button class="hero-dot {{ $i === 0 ? 'active' : '' }}" onclick="changeHero({{ $i }})"></button>
    @endforeach
  </div>
</section>

@if($showSection('show_about', true))
<section class="about-section">
  <div class="container px-lg-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <div class="about-img-wrapper"><div class="about-img-box"><img src="{{ \App\Support\Homepage::image('about_image') }}" class="img-fluid" alt="{{ strip_tags($h('about_title')) }}" /></div></div>
      </div>
      <div class="col-lg-6 ps-lg-5 reveal">
        <div class="section-title-wrap">
          <span class="section-tagline">{{ $h('about_tagline', __('frontend.home.about_tagline')) }}</span>
          <h2 class="section-main-title">{!! $h('about_title', __('frontend.home.about_title')) !!}</h2>
          <div class="d-flex align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
        </div>
        <div class="about-text-content">
          <p class="mb-4 opacity-75">{!! $h('about_text_1', __('frontend.home.about_text_1')) !!}</p>
          <p class="mb-4 opacity-75">{!! $h('about_text_2', __('frontend.home.about_text_2')) !!}</p>
          <p class="mb-4 opacity-75">{!! $h('about_text_3', __('frontend.home.about_text_3')) !!}</p>
        </div>
        <div class="row g-4 mt-2">
          <div class="col-6 col-md-4"><div class="about-stat"><span class="stat-num">{{ \App\Support\Homepage::stat('stat1_number', '3+') }}</span><span class="stat-text">{{ $h('stats_countries', __('frontend.home.stats_countries')) }}</span></div></div>
          <div class="col-6 col-md-4"><div class="about-stat"><span class="stat-num">{{ \App\Support\Homepage::stat('stat2_number', '100%') }}</span><span class="stat-text">{{ $h('stats_designs', __('frontend.home.stats_designs')) }}</span></div></div>
        </div>
        <a href="{{ route('about') }}" class="btn btn-quote mt-5">{{ $h('more_about', __('frontend.home.more_about')) }} <i class="fa-solid fa-arrow-right ms-2"></i></a>
      </div>
    </div>
  </div>
</section>
@endif

@if($showSection('show_products', true))
<section class="products-section-v2 reveal">
  <div class="container mb-5">
    <div class="row align-items-end">
      <div class="col-8">
        <span class="section-tagline">{{ $h('products_tagline', __('frontend.home.products_tagline')) }}</span>
        <h2 class="section-main-title mb-0">{{ $h('products_title', __('frontend.home.products_title')) }}</h2>
        <div class="d-flex align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
      </div>
      <div class="col-4 text-end">
        <div class="carousel-controls d-none d-lg-block">
          <button class="control-btn" onclick="scrollV2(-400)"><i class="fa-solid fa-arrow-left"></i></button>
          <button class="control-btn" onclick="scrollV2(400)"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
      </div>
    </div>
  </div>
  <div class="carousel-outer-container">
    <div class="product-slider" id="sliderV2">
      @forelse($products as $product)
      <div class="product-card-v2" onclick="window.location.href='{{ route('product-detail', $product->slug) }}'">
        @if($loop->first)<div class="popular-badge">{{ $h('top_selling', __('frontend.home.top_selling')) }}</div>@endif
        <div class="hover-icon-box"><i class="fa-solid fa-arrow-right"></i></div>
        <img src="{{ $product->getFirstMediaUrl('product_thumbnails') ?: $product->getFirstMediaUrl('product_images') ?: asset('front/images/placeholder.png') }}" class="card-img" alt="{{ $product->name }}" />
        <h4 class="product-title-text">{{ $product->name }}</h4>
        <div class="product-overlay"></div>
      </div>
      @empty
      @foreach(range(0,3) as $i)
      <div class="product-card-v2">
        @if($i === 0)<div class="popular-badge">{{ $h('top_selling', __('frontend.home.top_selling')) }}</div>@endif
        <div class="hover-icon-box"><i class="fa-solid fa-arrow-right"></i></div>
        @php $exampleImages = \App\Support\Homepage::images('products_images'); @endphp<img src="{{ $exampleImages[$i % max(count($exampleImages), 1)] ?? '' }}" class="card-img" alt="" />
        <h4 class="product-title-text">{{ ['Veranda\'s','Glazen wanden','Kozijnen','Inside Doors'][$i] }}</h4>
        <div class="product-overlay"></div>
      </div>
      @endforeach
      @endforelse
    </div>
  </div>
  <div class="container px-3"><div class="custom-progress-container"><div class="custom-progress-bar" id="p-bar"></div></div></div>
</section>
@endif

@if($showSection('show_steps', true))
<section class="steps-section">
  <div class="container px-lg-5">
    <div class="text-center mb-5 reveal">
      <span class="section-tagline">{{ $h('steps_tagline', __('frontend.home.steps_tagline')) }}</span>
      <h2 class="section-main-title">{{ $h('steps_title', __('frontend.home.steps_title')) }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-0">
      <div class="col-lg-3 col-md-6"><div class="step-card step-reveal delay-1"><div class="step-accent-border"></div><div class="step-number-bg">1</div><div class="step-icon-box shadow-sm"><i class="fa-solid fa-comments-dollar"></i></div><h3 class="step-title">{{ $h('step1_title', __('frontend.home.step1_title')) }}</h3><p class="step-text">{{ $h('step1_text', __('frontend.home.step1_text')) }}</p></div></div>
      <div class="col-lg-3 col-md-6"><div class="step-card step-reveal delay-2"><div class="step-accent-border"></div><div class="step-number-bg">2</div><div class="step-icon-box shadow-sm"><i class="fa-solid fa-file-signature"></i></div><h3 class="step-title">{{ $h('step2_title', __('frontend.home.step2_title')) }}</h3><p class="step-text">{{ $h('step2_text', __('frontend.home.step2_text')) }}</p></div></div>
      <div class="col-lg-3 col-md-6"><div class="step-card step-reveal delay-3"><div class="step-accent-border"></div><div class="step-number-bg">3</div><div class="step-icon-box shadow-sm"><i class="fa-solid fa-ruler-combined"></i></div><h3 class="step-title">{{ $h('step3_title', __('frontend.home.step3_title')) }}</h3><p class="step-text">{{ $h('step3_text', __('frontend.home.step3_text')) }}</p></div></div>
      <div class="col-lg-3 col-md-6"><div class="step-card step-reveal delay-4"><div class="step-accent-border"></div><div class="step-number-bg">4</div><div class="step-icon-box shadow-sm"><i class="fa-solid fa-house-chimney-window"></i></div><h3 class="step-title">{{ $h('step4_title', __('frontend.home.step4_title')) }}</h3><p class="step-text">{{ $h('step4_text', __('frontend.home.step4_text')) }}</p></div></div>
    </div>
  </div>
</section>
@endif

@if($showSection('show_gallery', true))
<section class="gallery-section reveal">
  <div class="container px-lg-5">
    <div class="text-center mb-5">
      <span class="section-tagline">{{ $h('gallery_tagline', __('frontend.home.gallery_tagline')) }}</span>
      <h2 class="section-main-title">{{ $h('gallery_title', __('frontend.home.gallery_title')) }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="az-gallery-grid">
      @forelse($projects as $project)
      @php $pImg = $project->image ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1000'; @endphp
      <div class="gallery-item {{ $loop->first ? 'item-big' : ($loop->iteration === 2 ? 'item-tall' : '') }} shadow-sm" onclick="window.location.href='{{ route('project-detail', $project->id) }}'">
        <img src="{{ $pImg }}" alt="{{ $project->name }}" />
        <div class="gallery-overlay"><div class="view-btn"><i class="fa-solid fa-expand"></i></div></div>
      </div>
      @empty
      @foreach(\App\Support\Homepage::images('gallery_images') as $i => $img)
      <div class="gallery-item {{ $i === 0 ? 'item-big' : ($i === 1 ? 'item-tall' : '') }} shadow-sm" onclick="openLightbox({{ $i }})"><img src="{{ $img }}" alt="" /><div class="gallery-overlay"><div class="view-btn"><i class="fa-solid fa-expand"></i></div></div></div>
      @endforeach
      @endforelse
    </div>
  </div>
</section>
@endif

@if($showSection('show_testimonials', true) && $testimonials->count() > 0)
<section class="testimonials-section reveal" style="padding:80px 0;background:#f8fafc;">
  <div class="container px-lg-5">
    <div class="text-center mb-5">
      <span class="section-tagline">{{ $h('testimonials_tagline', __('frontend.home.testimonials_tagline')) }}</span>
      <h2 class="section-main-title">{{ $h('testimonials_title', __('frontend.home.testimonials_title')) }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-4">
      @foreach($testimonials as $testimonial)
      <div class="col-md-4 reveal">
        <div class="testimonial-card" style="background:#fff;border-radius:20px;padding:30px 25px;border:1px solid #edf2f7;height:100%;transition:.4s;">
          <div class="d-flex align-items-center mb-3">
            <div class="stars" style="color:var(--cta-orange);">
              @for($s = 0; $s < 5; $s++)
              <i class="fa{{ $s < $testimonial->rating ? 's' : 'r' }} fa-star"></i>
              @endfor
            </div>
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

@php
    $hasGoogleReviews = !empty($googleReviews['reviews']);
    $hasTrustpilotReviews = !empty($trustpilotReviews['reviews']);
    $hasTrustpilotWidget = !empty($trustpilot['business_unit_id']);
    $visibleReviewColumns = ($hasGoogleReviews ? 1 : 0) + (($hasTrustpilotReviews || $hasTrustpilotWidget) ? 1 : 0);
    $reviewColumnClass = $visibleReviewColumns === 2 ? 'col-lg-6' : 'col-lg-8';
@endphp
@if($showSection('show_reviews', true) && ($hasGoogleReviews || $hasTrustpilotReviews || $hasTrustpilotWidget))
<section class="external-reviews-section reveal" style="padding:80px 0;">
  <div class="container px-lg-5">
    <div class="text-center mb-5">
      <span class="section-tagline">{{ $h('reviews_tagline') }}</span>
      <h2 class="section-main-title">{{ $h('reviews_title') }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-4 justify-content-center">
      @if($hasGoogleReviews)
      <div class="{{ $reviewColumnClass }}">
        <div class="d-flex align-items-center justify-content-between mb-3" style="background:#fff;border:1px solid #edf2f7;border-radius:16px;padding:18px 22px;">
          <div class="d-flex align-items-center gap-3">
            <img src="https://www.google.com/favicon.ico" alt="Google" style="width:36px;height:36px;border-radius:50%;" />
            <div>
              <strong style="color:var(--primary-blue);">{{ __('frontend.static.pages_index.google_reviews') }}</strong>
              <div class="stars" style="color:var(--cta-orange);">
                @for($s = 0; $s < 5; $s++)
                <i class="fa{{ $s < round($googleReviews['rating'] ?? 0) ? 's' : 'r' }} fa-star"></i>
                @endfor
              </div>
            </div>
          </div>
          <div class="text-end">
            <strong style="font-size:1.5rem;color:var(--primary-blue);">{{ $googleReviews['rating'] ?? '-' }}</strong>
            <div class="small text-muted">{{ $googleReviews['total'] ?? 0 }} {{ __('frontend.home.reviews_count') }}</div>
          </div>
        </div>
        <div class="row g-3">
          @foreach($googleReviews['reviews'] as $review)
          <div class="col-md-6">
            <div class="testimonial-card" style="background:#fff;border-radius:16px;padding:20px;border:1px solid #edf2f7;height:100%;">
              <div class="stars mb-2" style="color:var(--cta-orange);font-size:13px;">
                @for($s = 0; $s < 5; $s++)
                <i class="fa{{ $s < ($review['rating'] ?? 0) ? 's' : 'r' }} fa-star"></i>
                @endfor
              </div>
              <p class="opacity-75 mb-2" style="font-size:13px;line-height:1.7;">"{{ $review['text'] }}"</p>
              <small class="text-muted">{{ $review['author'] }} &middot; {{ $review['relative'] }}</small>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
      @if($hasTrustpilotReviews || $hasTrustpilotWidget)
      <div class="{{ $reviewColumnClass }}">
        @if($hasTrustpilotReviews)
        <div class="d-flex align-items-center justify-content-between mb-3" style="background:#fff;border:1px solid #edf2f7;border-radius:16px;padding:18px 22px;">
          <div class="d-flex align-items-center gap-3">
            <img src="https://cdn.trustpilot.net/brand-assets/1.1.0/logo.svg" alt="Trustpilot" style="width:36px;height:36px;border-radius:50%;object-fit:contain;" />
            <div>
              <strong style="color:var(--primary-blue);">Trustpilot</strong>
              <div class="stars" style="color:var(--cta-orange);">
                @for($s = 0; $s < 5; $s++)
                <i class="fa{{ $s < round($trustpilotReviews['rating'] ?? 0) ? 's' : 'r' }} fa-star"></i>
                @endfor
              </div>
            </div>
          </div>
          <div class="text-end">
            <strong style="font-size:1.5rem;color:var(--primary-blue);">{{ $trustpilotReviews['rating'] ?? '-' }}</strong>
            <div class="small text-muted">{{ $trustpilotReviews['total'] ?? 0 }} {{ __('frontend.home.reviews_count') }}</div>
          </div>
        </div>
        <div class="row g-3">
          @foreach($trustpilotReviews['reviews'] as $review)
          <div class="col-md-6">
            <div class="testimonial-card" style="background:#fff;border-radius:16px;padding:20px;border:1px solid #edf2f7;height:100%;">
              <div class="stars mb-2" style="color:var(--cta-orange);font-size:13px;">
                @for($s = 0; $s < 5; $s++)
                <i class="fa{{ $s < ($review['rating'] ?? 0) ? 's' : 'r' }} fa-star"></i>
                @endfor
              </div>
              <p class="opacity-75 mb-2" style="font-size:13px;line-height:1.7;">"{{ $review['text'] }}"</p>
              <small class="text-muted">{{ $review['author'] }} &middot; {{ $review['relative'] }}</small>
            </div>
          </div>
          @endforeach
        </div>
        @if(!empty($trustpilotReviews['profile_url']))
        <div class="mt-3 text-center">
          <a href="{{ $trustpilotReviews['profile_url'] }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
            {{ __('frontend.home.reviews_view_all') }} Trustpilot
          </a>
        </div>
        @endif
        @else
        <div class="trustpilot-widget" data-locale="{{ $trustpilot['locale'] }}" data-template-id="{{ $trustpilot['template_id'] }}" data-businessunit-id="{{ $trustpilot['business_unit_id'] }}" data-style-height="100%" data-style-width="100%" data-theme="light">
          <a href="{{ $trustpilot['profile_url'] ?: 'https://www.trustpilot.com' }}" target="_blank" rel="noopener">Trustpilot</a>
        </div>
        @endif
      </div>
      @endif
    </div>
  </div>
</section>
@endif

@if($showSection('show_social', false) && (!empty($facebookPosts) || !empty($instagramPosts)))
<section class="social-feed-section reveal" style="padding:0 0 80px;">
  <div class="container px-lg-5">
    <div class="text-center mb-5">
      <span class="section-tagline">{{ $h('social_tagline') }}</span>
      <h2 class="section-main-title">{{ $h('social_title') }}</h2>
      <div class="d-flex justify-content-center align-items-center mt-3"><span class="decorative-line"></span><span class="decorative-dot"></span></div>
    </div>
    <div class="row g-4">
      @foreach($instagramPosts as $post)
      <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ $post['url'] }}" target="_blank" rel="noopener" class="d-block text-decoration-none">
          <div style="position:relative;border-radius:14px;overflow:hidden;aspect-ratio:1;background:#eef2f7;">
            @if($post['image'])
            <img src="{{ $post['image'] }}" alt="Instagram" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />
            @else
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;"><i class="fa-brands fa-instagram fs-2"></i></div>
            @endif
            <div style="position:absolute;inset:0;background:rgba(10,25,41,.4);opacity:0;transition:.3s;display:flex;align-items:center;justify-content:center;color:#fff;" class="social-hover"><i class="fa-brands fa-instagram fs-3"></i></div>
          </div>
        </a>
      </div>
      @endforeach
      @foreach($facebookPosts as $post)
      <div class="col-md-6 col-lg-4">
        <div style="background:#fff;border:1px solid #edf2f7;border-radius:16px;padding:20px;height:100%;display:flex;flex-direction:column;transition:.3s;" class="social-card">
          @if($post['image'])
          <div style="border-radius:12px;overflow:hidden;margin-bottom:14px;aspect-ratio:16/9;background:#eef2f7;">
            <img src="{{ $post['image'] }}" alt="Facebook" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />
          </div>
          @endif
          @if($post['message'])
          <p class="opacity-75 mb-3" style="font-size:14px;line-height:1.7;">{{ $post['message'] }}</p>
          @endif
          <div class="mt-auto d-flex align-items-center justify-content-between">
            <small class="text-muted">{{ $post['time'] }}</small>
            <a href="{{ $post['url'] }}" target="_blank" rel="noopener" class="btn btn-sm" style="background:var(--primary-blue);color:#fff;border-radius:8px;"><i class="fa-brands fa-facebook me-1"></i>{{ __('frontend.home.social_view_post') }}</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($showSection('show_cta', true))
<section class="final-cta-section">
  <div class="cta-container reveal">
    <span class="cta-tagline">{{ $h('cta_tagline', __('frontend.home.cta_tagline')) }}</span>
    <h2 class="cta-title">{{ $h('cta_title', __('frontend.home.cta_title')) }}</h2>
    <p class="cta-desc">{{ $h('cta_desc', __('frontend.home.cta_desc')) }}</p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="{{ route('quote') }}" class="btn-cta-main"><span>{{ $h('cta_quote_button', __('frontend.home.cta_quote_button')) }}</span><i class="fa-solid fa-arrow-right-long"></i></a>
      <a href="{{ \App\Support\Homepage::whatsappUrl() ?? route('contact') }}" target="_blank" rel="noopener" class="btn btn-outline-light px-5 py-3 d-flex align-items-center gap-2 border-2 fw-bold" style="border-radius:12px"><i class="fa-brands fa-whatsapp fs-4"></i>{{ $h('cta_whatsapp_button', __('frontend.home.cta_whatsapp_button')) }}</a>
    </div>
  </div>
</section>
@endif

<div class="modal fade gallery-modal" id="lightboxModal" tabindex="-1">
  <button type="button" class="btn-close-gallery" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content text-center">
      <div class="modal-body p-0">
        <div class="modal-img-wrap">
          <button class="nav-btn prev-btn" onclick="prevImg()"><i class="fa-solid fa-chevron-left"></i></button>
          <img src="" id="modalImg" class="img-fluid" alt="Full Image" />
          <button class="nav-btn next-btn" onclick="nextImg()"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@include('layouts.partials.pwa-install-button')
@if(!empty($trustpilot['business_unit_id']))
<script type="text/javascript" src="https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
@endif
@php
$heroSlidesData = $heroSlides->map(fn($s) => [
  'title' => $s->title,
  'desc' => $s->description,
  'tag' => $s->tag,
  'subtitle' => $s->subtitle,
  'btn_text' => $s->btn_text,
  'btn_url' => $s->btn_url,
  'img' => $s->heroImageUrl(),
  'type' => $s->heroMediaType(),
  'video' => $s->heroVideoUrl(),
]);
$galleryImages = $projects->isNotEmpty() ? $projects->map(fn($p) => $p->image ?: \App\Support\Homepage::images('gallery_images')[0])->values() : collect(\App\Support\Homepage::images('gallery_images'));
@endphp
<script>
const heroData = @json($heroSlidesData);
let currentImg = 0;
let heroTimer = null;

function changeHero(i) {
  if (i === currentImg && heroData.length > 1) return;
  currentImg = i;
  const d = heroData[i];
  document.querySelectorAll('.hero-thumb').forEach((t,idx) => t.classList.toggle('active',idx===i));
  document.querySelectorAll('.hero-dot').forEach((t,idx) => t.classList.toggle('active',idx===i));
  document.getElementById('hero-title').innerHTML = d.title || @json($h('hero_default_title'));
  document.getElementById('hero-desc').textContent = d.desc || @json($h('hero_default_desc'));
  document.getElementById('hero-tag').textContent = d.tag || '';
  const btn = document.getElementById('hero-btn');
  if (d.btn_text) { btn.innerHTML = d.btn_text + ' <i class="fa-solid fa-arrow-right ms-2"></i>'; btn.href = d.btn_url || '#'; }
  else { btn.innerHTML = @json($h('hero_discover')) + ' <i class="fa-solid fa-arrow-right ms-2"></i>'; btn.href = '{{ route('products') }}'; }
  const section = document.querySelector('.hero-section');
  const video = document.getElementById('hero-video');
  if (d.type === 'video' && d.video) {
    section.classList.add('video-active');
    if (video) {
      if (video.src !== d.video) {
        video.src = d.video;
        video.load();
      }
      video.play().catch(() => {});
    }
  } else {
    section.classList.remove('video-active');
    if (video) { video.pause(); video.removeAttribute('src'); video.load(); }
    section.style.backgroundImage = `url(${d.img})`;
  }
  resetHeroTimer();
}

function resetHeroTimer() {
  if (heroTimer) clearInterval(heroTimer);
  if (heroData.length > 1) heroTimer = setInterval(() => changeHero((currentImg + 1) % heroData.length), 7000);
}

if (heroData.length > 0) {
  const first = heroData[0];
  if (first.type === 'video' && first.video) {
    document.querySelector('.hero-section').classList.add('video-active');
  } else {
    document.querySelector('.hero-section').style.backgroundImage = `url(${first.img})`;
  }
  resetHeroTimer();
}
const galleryImages = @json($galleryImages);
function scrollV2(px) { document.getElementById('sliderV2').scrollBy({ left: px, behavior: 'smooth' }); }
function openLightbox(i) { currentImg=i; document.getElementById('modalImg').src=galleryImages[i]; new bootstrap.Modal('#lightboxModal').show(); }
function nextImg() { currentImg=(currentImg+1)%galleryImages.length; document.getElementById('modalImg').src=galleryImages[currentImg]; }
function prevImg() { currentImg=(currentImg-1+galleryImages.length)%galleryImages.length; document.getElementById('modalImg').src=galleryImages[currentImg]; }
</script>
<script src="{{ asset('front/js/index.js') }}"></script>
@endpush
