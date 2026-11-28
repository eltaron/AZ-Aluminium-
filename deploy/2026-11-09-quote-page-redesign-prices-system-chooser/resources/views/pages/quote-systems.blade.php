@extends('layouts.app')

@section('title', __('frontend.quote.meta_title'))
@section('meta_description', __('frontend.quote.meta_description'))

@push('styles')
<link rel="stylesheet" href="{{ asset('front/css/quote.css') }}">
<style>
  .qs-wrap { padding: 32px 0 64px; }
  .qs-intro { font-size: 15px; color: var(--slate-600); margin: 0 0 24px; }
  .qs-cat { font-size: 13px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--slate-500); margin: 32px 0 14px; }
  .qs-cat:first-of-type { margin-top: 0; }
  .qs-grid { display: grid; grid-template-columns: 1fr; gap: 18px; }
  @media (min-width: 640px) { .qs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (min-width: 1024px) { .qs-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
  @media (min-width: 1400px) { .qs-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
  .qs-card { display: flex; flex-direction: column; background: #fff; border-radius: 18px; overflow: hidden; text-decoration: none; color: inherit;
    box-shadow: 0 0 0 1px var(--slate-200); transition: box-shadow .2s ease, transform .2s ease; }
  .qs-card:hover, .qs-card:focus-visible { transform: translateY(-3px); box-shadow: 0 0 0 2px var(--primary-blue), 0 14px 30px rgba(15,23,42,.10); color: inherit; }
  .qs-img { aspect-ratio: 4/3; background: var(--slate-100); overflow: hidden; }
  .qs-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s ease; }
  .qs-card:hover .qs-img img { transform: scale(1.04); }
  .qs-body { padding: 16px 18px 18px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
  .qs-name { font-size: 17px; font-weight: 700; color: var(--slate-900); margin: 0; }
  .qs-desc { font-size: 13px; color: var(--slate-500); margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .qs-cta { margin-top: auto; padding-top: 10px; font-size: 14px; font-weight: 700; color: var(--cta-orange); display: inline-flex; align-items: center; gap: 6px; }
  [dir="rtl"] .qs-cta svg { transform: scaleX(-1); }
  .qs-general { margin-top: 36px; padding: 18px 20px; border-radius: 16px; background: #fff; box-shadow: 0 0 0 1px var(--slate-200);
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; color: var(--slate-600); }
</style>
@endpush

@section('content')
<main class="quote-page">
  <section class="mw-hero">
    <div class="container px-lg-5">
      <div class="mw-content">
        <nav aria-label="breadcrumb" class="mb-3">
          <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px;">{{ __('frontend.nav.home') }}</a></li>
            <li class="breadcrumb-item active" style="color: rgba(255,255,255,0.8); font-size: 13px;">{{ __('frontend.quote.title') }}</li>
          </ol>
        </nav>
        <h1>{{ __('frontend.quote.title') }}</h1>
        <p>{{ __('frontend.quote.choose_system_subtitle') }}</p>
      </div>
    </div>
  </section>

  <div class="container px-lg-5 qs-wrap">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php $multipleCategories = $categories->count() > 1; @endphp
    @forelse ($categories as $category)
      @if ($multipleCategories)
        <h2 class="qs-cat">{{ $category->name }}</h2>
      @endif
      <div class="qs-grid">
        @foreach ($category->products as $system)
          <a class="qs-card" href="{{ route('product.quote', $system->slug) }}">
            <div class="qs-img">
              <img src="{{ $system->getFirstMediaUrl('product_thumbnails') ?: $system->getFirstMediaUrl('product_images') ?: asset('front/images/placeholder.png') }}" alt="{{ $system->name }}" loading="lazy">
            </div>
            <div class="qs-body">
              <h3 class="qs-name">{{ $system->name }}</h3>
              @if ($system->short_description)
                <p class="qs-desc">{{ $system->short_description }}</p>
              @endif
              <span class="qs-cta">
                {{ __('frontend.quote.configure_system') }}
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
              </span>
            </div>
          </a>
        @endforeach
      </div>
    @empty
      <p class="text-muted text-center py-5">{{ __('frontend.common.no_data') }}</p>
    @endforelse

  </div>
</main>
@endsection
