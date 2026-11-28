@extends('layouts.app')

@section('title', 'AZ Aluminium | Precision & Architectural Elegance')
@section('meta_description', 'Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades.')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/css/products.css') }}">
@endpush

@section('content')
<main>
  <section class="products-header-section">
    <div class="header-accent-txt">{{ __('frontend.static.pages_products.systems') }}</div>
    <div class="container px-lg-5">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="breadcrumb-custom reveal">
            <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span class="text-white">{{ __('frontend.nav.products') }}</span>
          </div>
          <div class="header-content">
            <h1 class="product-page-title reveal">
              {{ __('frontend.products.hero_title_1') }} <br />
              <span style="color: var(--footer-orange)">{{ __('frontend.products.hero_title_2') }}</span>
            </h1>
            <p class="product-page-desc reveal">{{ __('frontend.products.hero_desc') }}</p>
          </div>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block reveal">
          <div class="tech-badge p-4 border border-secondary rounded-4" style="border-style: dashed !important; border-color: rgba(255, 255, 255, 0.2) !important;">
            <i class="fa-solid fa-microchip fs-1 mb-3 text-white-50"></i>
            <h6 class="fw-bold mb-1">{{ __('frontend.products.hero_badge_title') }}</h6>
            <p class="small text-white-50 mb-0">{{ __('frontend.products.hero_badge_text') }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="products-main-area py-5 bg-white">
    <div class="container">
      <div class="custom-tab-wrapper">
        <div class="category-switcher reveal">
          @foreach($categories as $category)
          <button class="switch-btn {{ $loop->first ? 'active' : '' }}" onclick="filterCatalog('cat-{{ $category->id }}', this)">{{ $category->name }}</button>
          @endforeach
        </div>
      </div>
      @foreach($categories as $category)
      <div id="cat-{{ $category->id }}-panel" class="products-panel {{ $loop->first ? 'active-panel' : '' }}">
        <div class="row g-4">
          @forelse($category->products as $product)
          <div class="col-md-4 {{ $loop->first ? 'reveal' : '' }}">
            <div class="product-card-vertical shadow" onclick="window.location.href = '{{ route('product-detail', $product->slug) }}'">
              @if($loop->first)<div class="top-selling-badge">{{ __('frontend.home.top_selling') }}</div>@endif
              <img src="{{ $product->getFirstMediaUrl('product_thumbnails') ?: $product->getFirstMediaUrl('product_images') ?: asset('front/images/placeholder.png') }}" class="bg-image" alt="{{ $product->name }}" />
              <div class="card-bottom-title"><h3>{{ $product->name }}</h3></div>
              @if($product->short_description)<p class="px-3 mb-2 small text-muted">{{ $product->short_description }}</p>@endif
              <div class="card-actions-reveal"><a class="btn btn-quote" href="{{ route('product.quote', $product->slug) }}" onclick="event.stopPropagation()" style="border-radius: 50px">{{ __('frontend.nav.quote') }}</a></div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5"><p class="text-muted">{{ __('frontend.common.no_data') }}</p></div>
          @endforelse
        </div>
      </div>
      @endforeach
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
function filterCatalog(catId, btn) {
  document.querySelectorAll('.switch-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.products-panel').forEach(p => p.classList.remove('active-panel'));
  var panel = document.getElementById(catId + '-panel');
  if (panel) panel.classList.add('active-panel');
}
</script>
@endpush
