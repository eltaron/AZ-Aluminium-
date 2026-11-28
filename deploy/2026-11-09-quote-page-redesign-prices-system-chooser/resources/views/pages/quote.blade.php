@extends('layouts.app')

@section('title', $product ? __('frontend.quote.title') . ' — ' . $product->name . ' | AZ Aluminium' : __('frontend.quote.meta_title'))
@section('meta_description', __('frontend.quote.meta_description'))

@push('styles')
<link rel="stylesheet" href="{{ asset('front/css/quote.css') }}">
<script type="importmap">
{"imports": {"three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js", "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"}}
</script>
@endpush

@push('scripts')
<script type="module" src="{{ asset('front/js/quote-3d.js') }}"></script>
@endpush

@section('content')
<main class="quote-page">
  <section class="mw-hero">
    <div class="container px-lg-5">
      <div class="mw-content">
        <nav aria-label="breadcrumb" class="mb-3">
          <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px;">{{ __('frontend.nav.home') }}</a></li>
            @if ($product)
              <li class="breadcrumb-item"><a href="{{ route('products') }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px;">{{ __('frontend.nav.products') }}</a></li>
              <li class="breadcrumb-item"><a href="{{ route('product-detail', $product->slug) }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px;">{{ $product->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" style="color: rgba(255,255,255,0.8); font-size: 13px;">{{ __('frontend.quote.title') }}</li>
          </ol>
        </nav>
        <h1>{{ __('frontend.quote.title') }}@if ($product) — {{ $product->name }}@endif</h1>
        <p>{{ $product?->short_description ?: __('frontend.quote.subtitle') }}</p>
      </div>
    </div>
  </section>
  <div class="container-fluid px-3 px-lg-4" style="max-width:1760px;">
    @if (session('success'))
      <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
    <livewire:quote-builder :product-slug="$product?->slug" />
  </div>
</main>
@endsection
