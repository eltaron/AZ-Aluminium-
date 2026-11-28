@extends('layouts.app')

@section('title', $product->name . ' — AZ Aluminium')
@section('meta_description', $product->short_description ?? 'Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades.')

@push('styles')
<link rel="stylesheet" href="{{ asset('front/css/product-detail.css') }}">
<link rel="stylesheet" href="{{ asset('front/css/product-page.css') }}?v=3">
@endpush

@php
    $p = fn (string $key, array $replace = []) => __('frontend.product_page.' . $key, $replace);

    $images = $product->getMedia('product_images');
    if ($images->isEmpty()) {
        $images = $product->getMedia('product_thumbnails');
    }
    $imageUrls = $images->map(fn ($m) => $m->getUrl())->filter()->values();
    if ($imageUrls->isEmpty()) {
        $imageUrls = collect([asset('front/images/placeholder.png')]);
    }

    $avgRating = (float) $product->reviews->avg('rating');
    $reviewCount = $product->reviews->count();
    $brochure = $product->getMedia('product_brochures')->first();

    $technicalSpecs = collect($product->localizedTechnicalSpecs())
        ->map(fn ($value) => is_array($value) ? implode(', ', array_filter($value, 'filled')) : $value)
        ->filter(fn ($value) => filled($value))
        ->all();

    $faqs = $product->localizedFaqs();
    $successStories = $product->localizedSuccessStories();
    $features = $product->localizedFeatures();

    $optionGroups = collect($product->localizedOptions())
        ->map(fn ($group) => [
            'label' => is_array($group) ? ($group['label'] ?? '') : (string) $group,
            'values' => is_array($group) ? array_values(array_filter((array) ($group['values'] ?? []), 'filled')) : [],
        ])
        ->filter(fn ($group) => filled($group['label']) && $group['values'] !== [])
        ->values();

    $highlights = count($technicalSpecs)
        ? collect($technicalSpecs)->take(4)->map(fn ($val, $key) => ucwords(str_replace('_', ' ', $key)) . ': ' . $val)->values()->all()
        : [
            __('frontend.static.pages_product_detail.precision_engineered_high_grade_6063_t6'),
            __('frontend.static.pages_product_detail.certified_to_european_standards_for_qual'),
            __('frontend.static.pages_product_detail.customizable_ral_powder_coated_finishes'),
            __('frontend.static.pages_product_detail.professional_installation_by_certified_a'),
        ];

    // no warranty years set = no warranty shown to the customer
    $warranty = $product->warranty_years
        ? trans_choice('frontend.product_page.years', (int) $product->warranty_years, ['count' => $product->warranty_years])
        : null;
    $whatsapp = \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804';
    $money = fn ($v) => '€ ' . number_format((float) $v, 0, ',', '.');
    $stars = function (float $rating) {
        $html = '';
        for ($s = 1; $s <= 5; $s++) {
            $icon = $rating >= $s ? 'fa-solid fa-star' : ($rating >= $s - 0.5 ? 'fa-solid fa-star-half-stroke' : 'fa-regular fa-star');
            $html .= '<i class="' . $icon . '"></i>';
        }
        return $html;
    };

    $sections = array_filter([
        'overview' => $p('overview'),
        'specs' => $p('specifications'),
        'options' => count($optionGroups) ? $p('options') : null,
        'gallery' => $galleryItems->isNotEmpty() ? $p('gallery') : null,
        'reviews' => $p('reviews'),
        'faq' => count($faqs) ? $p('faq') : null,
    ]);
@endphp

@section('content')
<main class="pdp">
  {{-- ── Top: breadcrumb, gallery and buying card ── --}}
  <section class="pdp-top">
    <div class="container px-lg-5">
      <nav class="pdp-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="{{ route('products') }}">{{ __('frontend.nav.products') }}</a>
        @if ($product->category)
          <i class="fa-solid fa-chevron-right"></i>
          <span>{{ $product->category->name }}</span>
        @endif
        <i class="fa-solid fa-chevron-right"></i>
        <strong>{{ $product->name }}</strong>
      </nav>

      <div class="row g-4 g-xl-5">
        <div class="col-lg-7">
          <div class="pdp-gallery">
            <div class="pdp-stage">
              <img src="{{ $imageUrls->first() }}" id="mainProductImg" alt="{{ $product->name }}" data-index="0" onclick="pdpOpenLightbox()">
              @if ($product->category)<span class="pdp-stage-chip">{{ $product->category->name }}</span>@endif
              @if ($imageUrls->count() > 1)
                <button type="button" class="pdp-stage-nav prev" onclick="pdpStep(-1)" aria-label="{{ __('frontend.products.previous') }}"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="pdp-stage-nav next" onclick="pdpStep(1)" aria-label="{{ __('frontend.products.next') }}"><i class="fa-solid fa-chevron-right"></i></button>
              @endif
              <button type="button" class="pdp-stage-zoom" onclick="pdpOpenLightbox()">
                <i class="fa-solid fa-expand"></i>
                <span id="pdpCounter">1 / {{ $imageUrls->count() }}</span>
              </button>
            </div>
            @if ($imageUrls->count() > 1)
              <div class="pdp-thumbs" id="pdpThumbs">
                @foreach ($imageUrls as $url)
                  <button type="button" class="pdp-thumb {{ $loop->first ? 'active' : '' }}" onclick="pdpShow({{ $loop->index }})" aria-label="{{ $loop->iteration }}">
                    <img src="{{ $url }}" alt="" loading="lazy">
                  </button>
                @endforeach
              </div>
            @endif
          </div>
        </div>

        <div class="col-lg-5">
          <aside class="pdp-card">
            <h1 class="pdp-title">{{ $product->name }}</h1>
            <a href="#reviews" class="pdp-rating">
              <span class="pdp-stars">{!! $stars($avgRating) !!}</span>
              @if ($reviewCount)
                <span>{{ number_format($avgRating, 1, ',', '') }}</span>
                <span class="muted">· {{ trans_choice('frontend.product_page.reviews_count', $reviewCount, ['count' => $reviewCount]) }}</span>
              @else
                <span class="muted">{{ $p('no_reviews_short') }}</span>
              @endif
            </a>
            <p class="pdp-lead">{{ $product->short_description ?? \Illuminate\Support\Str::limit(html_entity_decode(strip_tags((string) $product->description)), 180) ?: __('frontend.products.fallback_desc') }}</p>

            @if ($product->base_price)
              <div class="pdp-price">
                <span class="label">{{ $p('starting_from') }}</span>
                <span class="amount">{{ $money($product->base_price) }}</span>
                <span class="note">{{ $p('price_note') }}</span>
              </div>
            @endif

            <ul class="pdp-highlights">
              @foreach ($highlights as $line)
                <li><i class="fa-solid fa-check"></i><span>{{ $line }}</span></li>
              @endforeach
            </ul>
            <a href="#specs" class="pdp-speclink">{{ __('frontend.products.technical_specs_btn') }} <i class="fa-solid fa-arrow-down"></i></a>

            {{-- quick estimate from the price list, then on to the configurator --}}
            <form class="pdp-estimate" id="pergolaConfig" onsubmit="event.preventDefault(); continueToConfigurator();">
              <div class="pdp-estimate-head">
                <i class="fa-solid fa-ruler-combined"></i>
                <span>{{ __('frontend.product_detail.config_title') }}</span>
              </div>
              @if ($dimConfig['enabled'])
              <div class="pdp-estimate-fields">
                @foreach ($dimConfig['enabled'] as $dimKey)
                  @if (! $loop->first)<span class="times">×</span>@endif
                  <label>
                    <span>{{ __('frontend.quote_builder.' . $dimKey) }} (m)</span>
                    <input type="number" data-dim="{{ $dimKey }}" min="{{ $dimConfig[$dimKey]['min'] }}" max="{{ $dimConfig[$dimKey]['max'] }}" step="{{ $dimConfig[$dimKey]['step'] }}" value="{{ $dimConfig[$dimKey]['default'] }}" oninput="updateEstimate()">
                  </label>
                @endforeach
              </div>
              @endif
              @if ($product->show_quote_prices ?? true)
              <div class="pdp-estimate-result">
                <span>{{ __('frontend.product_detail.config_estimate') }}</span>
                <strong id="configEstimate">—</strong>
              </div>
              @endif
              <button type="submit" class="pdp-btn pdp-btn-primary w-100">
                <span>{{ __('frontend.product_detail.config_continue') }}</span><i class="fa-solid fa-arrow-right"></i>
              </button>
              <p class="pdp-estimate-hint">{{ __('frontend.product_detail.config_hint') }}</p>
            </form>

            <div class="pdp-actions">
              <a href="{{ $whatsapp }}" class="pdp-btn pdp-btn-whatsapp" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i><span>{{ __('frontend.static.pages_product_detail.contact_via_whatsapp') }}</span></a>
            </div>

            <div class="pdp-trust">
              @if($warranty)
              <div><i class="fa-solid fa-shield-halved"></i><span><strong>{{ __('frontend.products.warranty_badge') }}</strong>{{ $warranty }}</span></div>
              @endif
              <div><i class="fa-solid fa-truck-fast"></i><span><strong>{{ $p('installation') }}</strong>{{ $p('installation_short') }}</span></div>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </section>

  {{-- ── Why this product ── --}}
  <section class="pdp-usps">
    <div class="container px-lg-5">
      {{-- blocks set per product in the admin (tab "Feature blocks"), else the standard ones --}}
      <div class="pdp-usps-grid" style="--usp-cols: {{ max(1, min(count($features), 4)) }}">
        @foreach ($features as $feature)
        <div class="pdp-usp"><i class="{{ $feature['icon'] ?? 'fa-solid fa-check' }}"></i><div><h3>{{ $feature['title'] }}</h3>@if (filled($feature['text'] ?? null))<p>{{ $feature['text'] }}</p>@endif</div></div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ── Section menu (sticks while scrolling) ── --}}
  <nav class="pdp-subnav" id="pdpSubnav">
    <div class="container px-lg-5">
      <div class="pdp-subnav-inner">
        <div class="pdp-subnav-links">
          @foreach ($sections as $id => $label)
            <a href="#{{ $id }}" data-section="{{ $id }}" class="{{ $loop->first ? 'active' : '' }}">{{ $label }}</a>
          @endforeach
        </div>
        <a href="{{ $quoteUrl }}" class="pdp-btn pdp-btn-primary pdp-subnav-cta">{{ __('frontend.static.pages_product_detail.request_quote') }}</a>
      </div>
    </div>
  </nav>

  <div class="container px-lg-5 pdp-body">
    {{-- Overview --}}
    <section class="pdp-section" id="overview">
      <div class="row g-4 g-xl-5 align-items-center">
        <div class="{{ $imageUrls->count() > 1 ? 'col-lg-7' : 'col-12' }}">
          <span class="pdp-eyebrow">{{ $p('about_product') }}</span>
          <h2 class="pdp-h2">{{ $product->name }}</h2>
          @php $description = (string) ($product->description ?: $product->short_description ?: __('frontend.products.fallback_desc')); @endphp
          {{-- the description is written in the admin rich-text editor --}}
          <div class="pdp-prose">{!! $description !== strip_tags($description) ? $description : nl2br(e($description)) !!}</div>
        </div>
        @if ($imageUrls->count() > 1)
          <div class="col-lg-5">
            <div class="pdp-overview-media">
              @foreach ($imageUrls->slice(1, 2) as $url)
                <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" onclick="pdpShow({{ $loop->index + 1 }}); pdpOpenLightbox()">
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </section>

    {{-- Specifications --}}
    <section class="pdp-section" id="specs">
      <span class="pdp-eyebrow">{{ __('frontend.products.specifications') }}</span>
      <h2 class="pdp-h2">{{ __('frontend.products.engineering_specs_title') }}</h2>
      <div class="row g-4">
        <div class="{{ $brochure ? 'col-lg-8' : 'col-12' }}">
          @if (count($technicalSpecs))
            <dl class="pdp-specs">
              @foreach ($technicalSpecs as $key => $val)
                <div><dt>{{ ucwords(str_replace('_', ' ', $key)) }}</dt><dd>{{ $val }}</dd></div>
              @endforeach
            </dl>
          @else
            <p class="pdp-empty">{{ __('frontend.products.no_specs') }}</p>
          @endif
        </div>
        @if ($brochure)
          <div class="col-lg-4">
            <a href="{{ $brochure->getUrl() }}" target="_blank" rel="noopener" class="pdp-brochure">
              <i class="fa-regular fa-file-pdf"></i>
              <div><strong>{{ $p('brochure_title') }}</strong><span>{{ $p('brochure_text') }}</span></div>
              <i class="fa-solid fa-download"></i>
            </a>
          </div>
        @endif
      </div>
    </section>

    {{-- Options & colours --}}
    @if (count($optionGroups))
      <section class="pdp-section" id="options">
        <span class="pdp-eyebrow">{{ __('frontend.products.options_colors') }}</span>
        <h2 class="pdp-h2">{{ $p('options_title') }}</h2>
        <p class="pdp-sub">{{ __('frontend.products.options_colors_intro') }}</p>
        <div class="pdp-options">
          @foreach ($optionGroups as $group)
            <div class="pdp-option-group">
              <h3>{{ $group['label'] }}</h3>
              <div class="pdp-chips">
                @foreach ($group['values'] as $value)
                  <span class="pdp-chip">{{ $value }}</span>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif

    {{-- Gallery of installations with this product --}}
    @if ($galleryItems->isNotEmpty())
      <section class="pdp-section" id="gallery">
        <span class="pdp-eyebrow">{{ __('frontend.products.gallery') }}</span>
        <h2 class="pdp-h2">{{ $p('gallery_title') }}</h2>
        <div class="pdp-masonry">
          @foreach ($galleryItems as $gi)
            @php $src = $gi->getFirstMediaUrl('gallery_images') ?: asset('front/images/placeholder.png'); @endphp
            <a href="{{ $src }}" target="_blank" rel="noopener" class="pdp-masonry-item">
              <img src="{{ $src }}" alt="{{ $gi->title ?? $product->name }}" loading="lazy">
              @if ($gi->title)<span>{{ $gi->title }}</span>@endif
            </a>
          @endforeach
        </div>
      </section>
    @endif

    {{-- Reviews --}}
    <section class="pdp-section" id="reviews">
      <span class="pdp-eyebrow">{{ $p('reviews') }}</span>
      <h2 class="pdp-h2">{{ $p('reviews_title') }}</h2>
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="pdp-score">
            <div class="value">{{ $reviewCount ? number_format($avgRating, 1, ',', '') : '—' }}</div>
            <div class="pdp-stars">{!! $stars($avgRating) !!}</div>
            <div class="muted">{{ $reviewCount ? trans_choice('frontend.product_page.reviews_count', $reviewCount, ['count' => $reviewCount]) : $p('no_reviews_short') }}</div>
            @for ($r = 5; $r >= 1; $r--)
              @php $n = $product->reviews->where('rating', $r)->count(); @endphp
              <div class="pdp-bar"><span>{{ $r }} <i class="fa-solid fa-star"></i></span><div><i style="width: {{ $reviewCount ? round($n / $reviewCount * 100) : 0 }}%"></i></div><span>{{ $n }}</span></div>
            @endfor
          </div>
        </div>
        <div class="col-lg-8">
          @forelse ($product->reviews->sortByDesc('created_at')->take(6) as $review)
            <article class="pdp-review">
              <div class="pdp-review-head">
                <span class="avatar">{{ mb_strtoupper(mb_substr($review->customer_name ?: '?', 0, 1)) }}</span>
                <div>
                  <strong>{{ $review->customer_name ?: $p('customer') }}</strong>
                  <span class="muted">{{ $review->created_at?->locale(app()->getLocale())->translatedFormat('j F Y') }}</span>
                </div>
                <span class="pdp-stars ms-auto">{!! $stars((float) $review->rating) !!}</span>
              </div>
              @if (filled($review->review))<p>{{ $review->review }}</p>@endif
            </article>
          @empty
            <div class="pdp-review pdp-review-empty">
              <i class="fa-regular fa-comments"></i>
              <p>{{ $p('no_reviews') }}</p>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    {{-- FAQ --}}
    @if (count($faqs))
      <section class="pdp-section" id="faq">
        <span class="pdp-eyebrow">{{ __('frontend.products.faq') }}</span>
        <h2 class="pdp-h2">{{ __('frontend.products.faq_title') }}</h2>
        <div class="pdp-faq">
          @foreach ($faqs as $faq)
            <details @if ($loop->first) open @endif>
              <summary>{{ $faq['question'] ?? '' }}<i class="fa-solid fa-plus"></i></summary>
              <p>{{ $faq['answer'] ?? '' }}</p>
            </details>
          @endforeach
        </div>
      </section>
    @endif
  </div>

  {{-- ── Success stories: swipe, arrows, dots or keyboard; follows the reading direction (Arabic: right to left) ── --}}
  @if (count($successStories))
  @php
      $storyImage = fn ($story) => !empty($story['image'])
          ? (\Illuminate\Support\Str::startsWith($story['image'], 'http') ? $story['image'] : asset('storage/' . $story['image']))
          : asset('front/images/placeholder.png');
      $storyCount = count($successStories);
  @endphp
  <section class="pdp-stories" id="success-stories" aria-roledescription="carousel" aria-label="{{ __('frontend.products.success_stories_title') }}">
    <div class="container px-lg-5">
      <div class="pdp-stories-head">
        <div>
          <span class="pdp-eyebrow">{{ __('frontend.products.success_stories_tagline') }}</span>
          <h2 class="pdp-h2 mb-0">{{ __('frontend.products.success_stories_title') }}</h2>
        </div>
        @if ($storyCount > 1)
        <div class="pdp-stories-nav">
          <span class="pdp-stories-count" dir="ltr" aria-live="polite"><strong data-story-current>1</strong> / {{ $storyCount }}</span>
          <button type="button" class="pdp-stories-btn" data-story-prev aria-label="{{ __('frontend.products.previous') }}"><i class="fa-solid fa-chevron-left"></i></button>
          <button type="button" class="pdp-stories-btn" data-story-next aria-label="{{ __('frontend.products.next') }}"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        @endif
      </div>

      <div class="pdp-stories-track {{ $storyCount === 1 ? 'is-single' : '' }}" data-story-track tabindex="0">
        @foreach ($successStories as $i => $story)
        <figure class="pdp-story" data-story role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $storyCount }}">
          <img src="{{ $storyImage($story) }}" alt="{{ $story['title'] ?? '' }}" loading="lazy">
          <figcaption>
            @if (!empty($story['location']))
            <span class="pdp-story-location"><i class="fa-solid fa-location-dot"></i> {{ $story['location'] }}</span>
            @endif
            <h3>{{ $story['title'] ?? '' }}</h3>
          </figcaption>
        </figure>
        @endforeach
      </div>

      @if ($storyCount > 1)
      <div class="pdp-stories-dots" role="tablist">
        @foreach ($successStories as $i => $story)
        <button type="button" role="tab" data-story-dot="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="{{ $i + 1 }} / {{ $storyCount }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"></button>
        @endforeach
      </div>
      @endif
    </div>
  </section>
  @endif

  {{-- ── Related products ── --}}
  @if ($related->isNotEmpty())
  <section class="pdp-related">
    <div class="container px-lg-5">
      <div class="pdp-related-head">
        <div>
          <span class="pdp-eyebrow">{{ __('frontend.static.pages_product_detail.more_solutions') }}</span>
          <h2 class="pdp-h2 mb-0">{{ __('frontend.static.pages_product_detail.you_might_also_like') }}</h2>
        </div>
        <a href="{{ route('products') }}" class="pdp-link">{{ __('frontend.static.pages_product_detail.view_entire_collection') }} <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="pdp-related-grid">
        @foreach ($related as $rel)
          <a href="{{ route('product-detail', $rel->slug) }}" class="pdp-related-card">
            <div class="media"><img src="{{ $rel->getFirstMediaUrl('product_images') ?: asset('front/images/placeholder.png') }}" alt="{{ $rel->name }}" loading="lazy"></div>
            <div class="body">
              <h3>{{ $rel->name }}</h3>
              @if ($rel->base_price)<span class="price">{{ $p('starting_from') }} <strong>{{ $money($rel->base_price) }}</strong></span>@endif
              <span class="more">{{ $p('view_product') }} <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  {{-- ── Closing call to action ── --}}
  <section class="pdp-cta">
    <div class="container px-lg-5">
      <div class="pdp-cta-box">
        <div>
          <h2>{{ $p('cta_title', ['product' => $product->name]) }}</h2>
          <p>{{ $p('cta_text') }}</p>
        </div>
        <div class="pdp-cta-actions">
          <a href="{{ $configuratorUrl }}" class="pdp-btn pdp-btn-primary">{{ __('frontend.product_detail.config_continue') }} <i class="fa-solid fa-arrow-right"></i></a>
          <a href="{{ $whatsapp }}" class="pdp-btn pdp-btn-ghost" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
        </div>
      </div>
    </div>
  </section>

  {{-- mobile: price and quote button always at hand --}}
  <div class="pdp-mobilebar">
    <div>
      @if ($product->base_price)<span>{{ $p('starting_from') }}</span><strong>{{ $money($product->base_price) }}</strong>@else<strong>{{ $product->name }}</strong>@endif
    </div>
    <a href="{{ $quoteUrl }}" class="pdp-btn pdp-btn-primary">{{ __('frontend.static.pages_product_detail.request_quote') }}</a>
  </div>

  {{-- full-screen photos --}}
  <div class="pdp-lightbox" id="pdpLightbox" onclick="if (event.target === this) pdpCloseLightbox()">
    <button type="button" class="close" onclick="pdpCloseLightbox()" aria-label="{{ $p('close') }}"><i class="fa-solid fa-xmark"></i></button>
    @if ($imageUrls->count() > 1)
      <button type="button" class="nav prev" onclick="pdpStep(-1)" aria-label="{{ __('frontend.products.previous') }}"><i class="fa-solid fa-chevron-left"></i></button>
      <button type="button" class="nav next" onclick="pdpStep(1)" aria-label="{{ __('frontend.products.next') }}"><i class="fa-solid fa-chevron-right"></i></button>
    @endif
    <img src="{{ $imageUrls->first() }}" id="pdpLightboxImg" alt="{{ $product->name }}">
  </div>
</main>
@endsection

@push('scripts')
<script>
  // ── gallery ──
  const pdpImages = @json($imageUrls->values());
  let pdpIndex = 0;
  function pdpShow(i) {
    pdpIndex = (i + pdpImages.length) % pdpImages.length;
    const src = pdpImages[pdpIndex];
    const main = document.getElementById('mainProductImg');
    main.classList.add('swap');
    setTimeout(() => { main.src = src; main.classList.remove('swap'); }, 150);
    document.getElementById('pdpLightboxImg').src = src;
    document.getElementById('pdpCounter').textContent = (pdpIndex + 1) + ' / ' + pdpImages.length;
    document.querySelectorAll('.pdp-thumb').forEach((t, n) => t.classList.toggle('active', n === pdpIndex));
    const active = document.querySelectorAll('.pdp-thumb')[pdpIndex];
    if (active) active.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
  }
  function pdpStep(d) { pdpShow(pdpIndex + (document.dir === 'rtl' ? -d : d)); }
  function pdpOpenLightbox() { document.getElementById('pdpLightbox').classList.add('open'); document.body.style.overflow = 'hidden'; }
  function pdpCloseLightbox() { document.getElementById('pdpLightbox').classList.remove('open'); document.body.style.overflow = ''; }
  document.addEventListener('keydown', (e) => {
    if (!document.getElementById('pdpLightbox').classList.contains('open')) return;
    if (e.key === 'Escape') pdpCloseLightbox();
    if (e.key === 'ArrowRight') pdpStep(1);
    if (e.key === 'ArrowLeft') pdpStep(-1);
  });

  // ── quick estimate from the price list of this system (same rule as the configurator) ──
  const configPriceTiers = @json($priceTiers);
  // size = { width, depth, height } of the dimensions this system uses (App\Support\Dimensions)
  function readSize() {
    const size = {};
    document.querySelectorAll('#pergolaConfig [data-dim]').forEach(i => { size[i.dataset.dim] = parseFloat(i.value) || 0; });
    return size;
  }
  function areaOf(s) {
    if ('width' in s && 'depth' in s) return s.width * s.depth;
    const used = ['width', 'depth', 'height'].filter(k => k in s).map(k => s[k]);
    return used.length === 0 ? 0 : used.length === 1 ? used[0] : used[0] * used[1];
  }
  function estimateFor(s) {
    const tier = configPriceTiers.find(t => ['width', 'depth', 'height'].every(k => !(k in s) || (s[k] >= t['min_' + k] && s[k] <= t['max_' + k])));
    if (!tier) return null;
    const u = tier.price_unit || 'm2';
    const qty = u === 'piece' ? 0 : ['width', 'depth', 'height'].includes(u) ? (s[u] || 0)
      : u === 'm3' ? Object.values(s).reduce((a, b) => a * b, 1) : areaOf(s);
    return tier.base_price + tier.price_per_m2 * qty;
  }
  function updateEstimate() {
    const out = document.getElementById('configEstimate');
    if (!out) return;
    const price = estimateFor(readSize());
    out.textContent = price === null
      ? @json(__('frontend.product_detail.config_no_price'))
      : @json(__('frontend.product_detail.config_from')) + ' € ' + price.toLocaleString('nl-NL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  function continueToConfigurator() {
    const url = new URL(@json($configuratorUrl));
    Object.entries(readSize()).forEach(([k, val]) => url.searchParams.set(k, val));
    window.location.href = url.toString();
  }

  // ── section menu: highlight the section in view ──
  document.addEventListener('DOMContentLoaded', () => {
    updateEstimate();
    const links = document.querySelectorAll('.pdp-subnav-links a');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        links.forEach((a) => a.classList.toggle('active', a.dataset.section === entry.target.id));
        const active = document.querySelector('.pdp-subnav-links a.active');
        if (active) active.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('.pdp-section').forEach((s) => observer.observe(s));

    // touch swipe on the main photo
    const stage = document.querySelector('.pdp-stage');
    let x0 = null;
    stage.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener('touchend', (e) => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) pdpStep(dx < 0 ? 1 : -1);
      x0 = null;
    });
  });
</script>
<script src="{{ asset('front/js/products.js') }}"></script>
<script>
  // success stories: arrows, dots and keyboard follow the reading direction (right to left in Arabic)
  (function () {
    var section = document.getElementById('success-stories');
    if (!section) return;
    var track = section.querySelector('[data-story-track]');
    var slides = Array.prototype.slice.call(section.querySelectorAll('[data-story]'));
    var dots = Array.prototype.slice.call(section.querySelectorAll('[data-story-dot]'));
    var current = section.querySelector('[data-story-current]');
    var prev = section.querySelector('[data-story-prev]');
    var next = section.querySelector('[data-story-next]');
    if (!track || slides.length < 2) return;
    var index = 0;

    // distance from one slide to the next (slide width + gap)
    function step() {
      return slides.length > 1 ? Math.abs(slides[1].offsetLeft - slides[0].offsetLeft) : track.clientWidth;
    }
    function isRtl() { return getComputedStyle(track).direction === 'rtl'; }

    function show(i) {
      index = Math.max(0, Math.min(i, lastIndex()));
      // scroll the track only (not the page); right to left scrolls to negative positions
      track.scrollTo({ left: (isRtl() ? -1 : 1) * index * step(), behavior: 'smooth' });
      mark(index);
    }

    // last position the track can scroll to (several slides may be visible at once)
    function lastIndex() {
      return Math.max(0, Math.min(slides.length - 1, Math.round((track.scrollWidth - track.clientWidth) / step())));
    }

    function mark(i) {
      var last = lastIndex();
      index = Math.max(0, Math.min(i, last));
      var visible = slides.length - last;
      if (current) current.textContent = visible > 1 && last > 0 ? (index + 1) + '–' + Math.min(index + visible, slides.length) : (index + 1);
      dots.forEach(function (d, n) {
        d.hidden = n > last;
        d.classList.toggle('active', n === index);
        d.setAttribute('aria-selected', n === index ? 'true' : 'false');
      });
      if (prev) prev.disabled = index === 0;
      if (next) next.disabled = index >= last;
    }

    if (prev) prev.addEventListener('click', function () { show(index - 1); });
    if (next) next.addEventListener('click', function () { show(index + 1); });
    dots.forEach(function (d) { d.addEventListener('click', function () { show(parseInt(d.getAttribute('data-story-dot'), 10)); }); });

    track.addEventListener('keydown', function (e) {
      var rtl = isRtl();
      if (e.key === 'ArrowRight') { e.preventDefault(); show(index + (rtl ? -1 : 1)); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); show(index + (rtl ? 1 : -1)); }
      if (e.key === 'Home') { e.preventDefault(); show(0); }
      if (e.key === 'End') { e.preventDefault(); show(slides.length - 1); }
    });

    // swiping by hand: the slide at the reading start becomes the current one
    var settle = null;
    track.addEventListener('scroll', function () {
      clearTimeout(settle);
      settle = setTimeout(function () {
        mark(Math.round(Math.abs(track.scrollLeft) / step()));
      }, 80);
    }, { passive: true });
    window.addEventListener('resize', function () { mark(index); });
    mark(0);
  })();
</script>
@endpush
