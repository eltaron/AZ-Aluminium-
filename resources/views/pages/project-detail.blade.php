@extends('layouts.app')

@section('title', 'Project Details — AZ Aluminium')
@section('meta_description', 'Explore a premium AZ Aluminium installation in detail.')

@push('styles')
<style>
  .pd-hero { position: relative; height: 70vh; min-height: 480px; overflow: hidden; }
  .pd-hero img { width: 100%; height: 100%; object-fit: cover; }
  .pd-hero .pd-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.7) 100%); }
  .pd-hero .pd-hero-content { position: absolute; bottom: 60px; left: 0; right: 0; }
  .pd-hero .pd-hero-content .bread-cr { font-size: 13px; letter-spacing: 1px; margin-bottom: 16px; }
  .pd-hero .pd-hero-content .bread-cr a { color: rgba(255,255,255,0.6); text-decoration: none; transition: .3s; }
  .pd-hero .pd-hero-content .bread-cr a:hover { color: #fff; }
  .pd-hero .pd-hero-content .bread-cr span { color: #fff; font-weight: 600; }
  .pd-hero .pd-hero-content h1 { font-size: 52px; font-weight: 700; color: #fff; margin: 0 0 12px; line-height: 1.1; }
  .pd-hero .pd-hero-content .pd-meta { display: flex; flex-wrap: wrap; gap: 20px; align-items: center; }
  .pd-hero .pd-hero-content .pd-meta span { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 500; }
  .pd-hero .pd-hero-content .pd-meta .pd-cat-badge { background: var(--footer-orange); color: #fff; padding: 4px 16px; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
  .pd-hero .pd-hero-content .pd-meta i { margin-right: 6px; }
  .pd-body { padding: 60px 0 80px; background: #fff; }
  .pd-body .pd-description { font-size: 16px; line-height: 1.8; color: #475569; max-width: 720px; margin-bottom: 40px; }
  .pd-gallery { margin-bottom: 50px; }
  .pd-gallery h3 { font-size: 20px; font-weight: 700; color: var(--primary-blue); margin-bottom: 20px; }
  .pd-gallery .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
  .pd-gallery .gallery-grid .gal-item { border-radius: 16px; overflow: hidden; cursor: pointer; position: relative; aspect-ratio: 4/3; transition: .4s; }
  .pd-gallery .gallery-grid .gal-item:hover { transform: scale(1.02); }
  .pd-gallery .gallery-grid .gal-item img { width: 100%; height: 100%; object-fit: cover; transition: .6s; }
  .pd-gallery .gallery-grid .gal-item:hover img { transform: scale(1.06); }
  .pd-gallery .gallery-grid .gal-item .gal-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; opacity: 0; transition: .3s; }
  .pd-gallery .gallery-grid .gal-item:hover .gal-overlay { opacity: 1; }
  .pd-gallery .gallery-grid .gal-item .gal-overlay i { color: #fff; font-size: 32px; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
  .pd-gallery .gallery-grid .gal-item.gal-featured { grid-column: span 2; grid-row: span 2; }
  .pd-details { margin-bottom: 50px; }
  .pd-details .row-gap { margin-bottom: 40px; }
  .pd-details .info-card { background: #f8fafc; border: 1px solid #edf2f7; border-radius: 16px; padding: 24px; height: 100%; }
  .pd-details .info-card .ic-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px; }
  .pd-details .info-card h6 { font-size: 14px; font-weight: 700; color: var(--primary-blue); margin-bottom: 4px; }
  .pd-details .info-card p { font-size: 13px; color: #64748b; margin: 0; }
  .pd-details .spec-list { list-style: none; padding: 0; margin: 0; }
  .pd-details .spec-list li { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #475569; }
  .pd-details .spec-list li:last-child { border-bottom: none; }
  .pd-details .spec-list li i { color: var(--cta-orange); font-size: 14px; width: 20px; text-align: center; }
  .pd-details .spec-list li .spec-label { font-weight: 600; color: var(--primary-blue); min-width: 120px; }
  .pd-details .tag-list { display: flex; flex-wrap: wrap; gap: 8px; }
  .pd-details .tag-list span { background: #f1f4f9; color: var(--header-gray); padding: 6px 16px; border-radius: 50px; font-size: 12px; font-weight: 500; }
  .pd-section { margin-bottom: 50px; }
  .pd-section h3 { font-size: 20px; font-weight: 700; color: var(--primary-blue); margin-bottom: 20px; }
  .pd-section h3 i { color: var(--cta-orange); }
  .pd-tech-table { border-radius: 16px; overflow: hidden; border: 1px solid #edf2f7; }
  .pd-tech-table table { margin: 0; }
  .pd-tech-table thead th { background: var(--primary-blue); color: #fff; font-size: 13px; font-weight: 600; padding: 14px 20px; }
  .pd-tech-table td { padding: 12px 20px; font-size: 14px; color: #475569; border-color: #f1f5f9; }
  .pd-tech-table tr:nth-child(even) td { background: #f8fafc; }
  .pd-feature-list { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .pd-feature-list li { display: flex; align-items: flex-start; gap: 12px; background: #f8fafc; border: 1px solid #edf2f7; border-radius: 12px; padding: 14px 16px; font-size: 14px; color: #475569; }
  .pd-feature-list li i { color: var(--cta-orange); font-size: 15px; margin-top: 3px; }
  .pd-case .case-card { background: #f8fafc; border: 1px solid #edf2f7; border-radius: 16px; padding: 26px; height: 100%; }
  .pd-case .case-card .cc-label { font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 12px; display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; border-radius: 50px; }
  .pd-case .case-card.challenge .cc-label { background: #fef3c7; color: #92400e; }
  .pd-case .case-card.solution .cc-label { background: #dbeafe; color: #1e40af; }
  .pd-case .case-card.result .cc-label { background: #dcfce7; color: #166534; }
  .pd-case .case-card p { font-size: 15px; line-height: 1.8; color: #475569; margin: 0; }
  .pd-case .case-card p:last-child { margin-bottom: 0; }
  .pd-related { margin-bottom: 50px; }
  .pd-related h3 { font-size: 20px; font-weight: 700; color: var(--primary-blue); margin-bottom: 20px; }
  .pd-related .rel-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
  .pd-related .rel-card { border-radius: 16px; overflow: hidden; cursor: pointer; border: 1px solid #edf2f7; transition: .4s; }
  .pd-related .rel-card:hover { transform: translateY(-6px); box-shadow: 0 15px 35px rgba(0,0,0,0.06); }
  .pd-related .rel-card img { width: 100%; height: 200px; object-fit: cover; }
  .pd-related .rel-card .rc-body { padding: 16px 18px; }
  .pd-related .rel-card .rc-body h6 { font-size: 14px; font-weight: 700; color: var(--primary-blue); margin: 0 0 4px; }
  .pd-related .rel-card .rc-body span { font-size: 12px; color: var(--header-gray); }
  .pd-related .rel-card .rc-body span i { margin-right: 4px; color: var(--cta-orange); }
  .pd-lightbox { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.92); align-items: center; justify-content: center; }
  .pd-lightbox.show { display: flex; }
  .pd-lightbox .lb-close { position: absolute; top: 20px; right: 30px; width: 50px; height: 50px; border-radius: 50%; border: none; background: rgba(255,255,255,0.1); color: #fff; font-size: 24px; cursor: pointer; transition: .25s; display: flex; align-items: center; justify-content: center; }
  .pd-lightbox .lb-close:hover { background: rgba(255,255,255,0.2); }
  .pd-lightbox .lb-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; border-radius: 50%; border: none; background: rgba(255,255,255,0.1); color: #fff; font-size: 22px; cursor: pointer; transition: .25s; display: flex; align-items: center; justify-content: center; }
  .pd-lightbox .lb-nav:hover { background: rgba(255,255,255,0.2); }
  .pd-lightbox .lb-prev { left: 20px; }
  .pd-lightbox .lb-next { right: 20px; }
  .pd-lightbox .lb-img-wrap { max-width: 85vw; max-height: 85vh; display: flex; align-items: center; justify-content: center; }
  .pd-lightbox .lb-img-wrap img { max-width: 100%; max-height: 85vh; border-radius: 12px; object-fit: contain; }
  .pd-lightbox .lb-counter { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); color: rgba(255,255,255,0.6); font-size: 14px; font-weight: 500; }
  .pd-cta { padding: 60px 0; background: #f8fafc; }
  .pd-cta .cta-inner { background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%); padding: 60px 50px; border-radius: 24px; color: #fff; text-align: center; position: relative; overflow: hidden; }
  .pd-cta .cta-inner::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(#ffffff0a 1px, transparent 0); background-size: 25px 25px; pointer-events: none; }
  .pd-cta .cta-inner h2 { font-size: 32px; font-weight: 700; position: relative; z-index: 1; }
  .pd-cta .cta-inner p { opacity: .8; max-width: 520px; margin: 12px auto 28px; position: relative; z-index: 1; }
  @media (max-width: 991px) {
    .pd-hero { height: 50vh; min-height: 360px; }
    .pd-hero .pd-hero-content h1 { font-size: 34px; }
    .pd-hero .pd-hero-content { bottom: 30px; }
    .pd-gallery .gallery-grid { grid-template-columns: 1fr 1fr; }
    .pd-gallery .gallery-grid .gal-item.gal-featured { grid-column: span 2; }
    .pd-related .rel-grid { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 576px) {
    .pd-hero { height: 40vh; min-height: 300px; }
    .pd-hero .pd-hero-content h1 { font-size: 26px; }
    .pd-gallery .gallery-grid { grid-template-columns: 1fr; }
    .pd-gallery .gallery-grid .gal-item.gal-featured { grid-column: span 1; grid-row: span 1; }
    .pd-related .rel-grid { grid-template-columns: 1fr; }
    .pd-lightbox .lb-nav { width: 40px; height: 40px; font-size: 16px; }
    .pd-lightbox .lb-prev { left: 8px; }
    .pd-lightbox .lb-next { right: 8px; }
    .pd-cta .cta-inner { padding: 36px 24px; }
    .pd-cta .cta-inner h2 { font-size: 24px; }
  }
</style>
@endpush

@section('content')
@php
$proj = $project;
$heroImg = $proj->cover_image ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1400';
$projectPhotos = $proj->getMedia('project_photos');
$galleryItems = $proj->galleryItems ?? collect();
$milestones = $proj->milestones ?? collect();
$specs = is_array($proj->technical_specs) ? $proj->technical_specs : [];
$features = is_array($proj->features) ? $proj->features : [];
$caseItems = [
    ['key' => 'challenge', 'label' => 'Challenge', 'icon' => 'fa-solid fa-triangle-exclamation'],
    ['key' => 'solution', 'label' => 'Solution', 'icon' => 'fa-solid fa-lightbulb'],
    ['key' => 'result', 'label' => 'Result', 'icon' => 'fa-solid fa-award'],
];
$caseVisible = collect($caseItems)->contains(fn ($c) => !empty($proj->{$c['key']}));
$relatedProducts = $galleryItems
    ->filter(fn ($gi) => $gi->product)
    ->map(fn ($gi) => $gi->product)
    ->unique('id')
    ->values();
$gallery = collect();
foreach ($projectPhotos as $media) {
    $gallery->push(['src' => $media->getUrl(), 'caption' => $media->name ?? '']);
}
foreach ($galleryItems->where('show_on_homepage', true) as $gi) {
    $gallery->push([
        'src' => $gi->getFirstMediaUrl('gallery_images') ?: $gi->getFirstMediaUrl('gallery_thumbnails') ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=800',
        'caption' => $gi->title ?? '',
    ]);
}
$galleryJson = $gallery->values();
@endphp
<main>
  <section class="pd-hero">
    <img src="{{ $heroImg }}" alt="{{ $proj->name }}" />
    <div class="pd-overlay"></div>
    <div class="pd-hero-content">
      <div class="container px-lg-5">
        <div class="bread-cr"><a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <a href="{{ route('projects') }}">{{ __('frontend.nav.projects') }}</a> / <span>{{ strtoupper($proj->name) }}</span></div>
        <h1>{{ $proj->name }}</h1>
        <div class="pd-meta">
          <span class="pd-cat-badge">{{ $proj->status ?? __('frontend.projects.status_completed') }}</span>
          @if($proj->location)<span><i class="fa-solid fa-location-dot"></i>{{ $proj->location }}</span>@endif
          @if($proj->end_date)<span><i class="fa-regular fa-calendar-check"></i>{{ $proj->end_date->format('M Y') }}</span>@endif
        </div>
      </div>
    </div>
  </section>
  <section class="pd-body">
    <div class="container px-lg-5">
      @if($proj->description)
      <p class="pd-description">{!! $proj->description !!}</p>
      @endif
      @if($gallery->count() > 0)
      <div class="pd-gallery">
        <h3><i class="fa-solid fa-images me-2" style="color:var(--cta-orange);"></i>{{ __('frontend.static.pages_project_detail.project_gallery') }}</h3>
        <div class="gallery-grid">
          @foreach($gallery as $gi)
          <div class="gal-item {{ $loop->first ? 'gal-featured' : '' }}" onclick="openLightbox({{ $galleryJson->toJson() }}, {{ $loop->index }})">
            <img src="{{ $gi['src'] }}" alt="{{ $gi['caption'] ?? '' }}" />
            <div class="gal-overlay"><i class="fa-solid fa-eye"></i></div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
      <div class="pd-details">
        <div class="row row-gap g-4">
          @if($proj->start_date)
          <div class="col-6 col-md-3"><div class="info-card"><div class="ic-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-calendar"></i></div><h6>{{ __('frontend.static.pages_project_detail.start_date') }}</h6><p>{{ $proj->start_date->format('M d, Y') }}</p></div></div>
          @endif
          @if($proj->end_date)
          <div class="col-6 col-md-3"><div class="info-card"><div class="ic-icon" style="background:#dcfce7;color:#166534;"><i class="fa-solid fa-calendar-check"></i></div><h6>{{ __('frontend.static.pages_project_detail.completed') }}</h6><p>{{ $proj->end_date->format('M d, Y') }}</p></div></div>
          @endif
          @if($proj->location)
          <div class="col-6 col-md-3"><div class="info-card"><div class="ic-icon" style="background:#e0e7ff;color:#3730a3;"><i class="fa-solid fa-location-dot"></i></div><h6>{{ __('frontend.static.pages_project_detail.location') }}</h6><p>{{ $proj->location }}</p></div></div>
          @endif
          @if($proj->status)
          <div class="col-6 col-md-3"><div class="info-card"><div class="ic-icon" style="background:#fef3c7;color:#92400e;"><i class="fa-solid fa-circle-check"></i></div><h6>{{ __('frontend.static.pages_project_detail.status') }}</h6><p>{{ ucfirst($proj->status) }}</p></div></div>
          @endif
        </div>
        @if($milestones->count() > 0)
        <div class="row g-4" style="margin-top:20px;">
          <div class="col-12">
            <h3 style="font-size:18px;font-weight:700;color:var(--primary-blue);margin-bottom:16px;"><i class="fa-solid fa-list me-2" style="color:var(--cta-orange);"></i>{{ __('frontend.static.pages_project_detail.project_milestones') }}</h3>
            <ul class="spec-list">
              @foreach($milestones as $ms)
              @php $done = ($ms->status ?? '') === 'completed'; @endphp
              <li><i class="fa-solid fa-{{ $done ? 'circle-check' : 'circle' }}" style="color:{{ $done ? 'var(--cta-orange)' : '#cbd5e1' }}"></i><span class="spec-label">{{ $ms->title }}</span><span>{{ $ms->description }} @if($ms->due_date)<small class="text-muted ms-2">({{ $ms->due_date->format('M d') }})</small>@endif</span></li>
              @endforeach
            </ul>
          </div>
        </div>
        @endif
      </div>
      @if(count($features) > 0)
      <div class="pd-section pd-features">
        <h3><i class="fa-solid fa-star me-2"></i>{{ __('frontend.static.pages_project_detail.key_features') }}</h3>
        <ul class="pd-feature-list">
          @foreach($features as $feature)
          <li><i class="fa-solid fa-circle-check"></i><span>{{ $feature['text'] ?? $feature }}</span></li>
          @endforeach
        </ul>
      </div>
      @endif
      @if(count($specs) > 0)
      <div class="pd-section pd-specs">
        <h3><i class="fa-solid fa-table-list me-2"></i>{{ __('frontend.static.pages_project_detail.technical_specifications') }}</h3>
        <div class="pd-tech-table table-responsive">
          <table class="table">
            <thead><tr><th>Attribute</th><th>Details</th></tr></thead>
            <tbody>
              @foreach($specs as $key => $val)
              <tr><td>{{ ucwords(str_replace('_', ' ', $key)) }}</td><td>{{ is_string($val) ? $val : (is_array($val) ? implode(', ', $val) : $val) }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
      @if($caseVisible)
      <div class="pd-section pd-case">
        <h3><i class="fa-solid fa-book-open me-2"></i>{{ __('frontend.static.pages_project_detail.project_story') }}</h3>
        <div class="row g-4">
          @foreach($caseItems as $ci)
          @if(!empty($proj->{$ci['key']}))
          <div class="col-md-4">
            <div class="case-card {{ $ci['key'] }}">
              <span class="cc-label"><i class="{{ $ci['icon'] }}"></i> {{ $ci['label'] }}</span>
              <div>{!! $proj->{$ci['key']} !!}</div>
            </div>
          </div>
          @endif
          @endforeach
        </div>
      </div>
      @endif
      @if($relatedProducts->count() > 0)
      <div class="pd-related">
        <h3><i class="fa-solid fa-cubes me-2" style="color:var(--cta-orange);"></i>{{ __('frontend.static.pages_project_detail.products_used_in_this_project') }}</h3>
        <div class="rel-grid">
          @foreach($relatedProducts as $rel)
          <div class="rel-card" onclick="window.location.href='{{ route('product-detail', $rel->slug) }}'">
            <img src="{{ $rel->getFirstMediaUrl('product_images') ?: asset('front/images/placeholder.png') }}" alt="{{ $rel->name }}" />
            <div class="rc-body">
              <h6>{{ $rel->name }}</h6>
              <span><i class="fa-solid fa-arrow-right"></i> {{ __('frontend.static.pages_project_detail.view_product') }}</span>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
      <div style="text-align:center;margin-top:40px;">
        <a href="{{ route('projects') }}" class="btn btn-quote px-5 py-3"><i class="fa-solid fa-arrow-left me-2"></i> {{ __('frontend.static.pages_project_detail.back_to_all_projects') }}</a>
      </div>
    </div>
  </section>
  <section class="pd-cta">
    <div class="container px-lg-5">
      <div class="cta-inner">
        <h2>{{ __('frontend.static.pages_project_detail.start_your_own_project_today') }}</h2>
        <p>{{ __('frontend.static.pages_project_detail.let_s_turn_your_vision_into_a_stunning_r') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ route('quote') }}" class="btn btn-quote btn-lg px-5 py-3">{{ __('frontend.static.pages_project_detail.get_a_free_quote') }} <i class="fa-solid fa-arrow-right ms-2"></i></a>
          <a href="{{ \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804' }}" target="_blank" class="btn btn-quote btn-lg px-5 py-3" style="background:#25d366;border-radius:50px;"><i class="fa-brands fa-whatsapp me-2"></i> {{ __('frontend.static.pages_project_detail.chat_on_whatsapp') }}</a>
        </div>
      </div>
    </div>
  </section>
</main>
<div class="pd-lightbox" id="lightbox">
  <button class="lb-close" onclick="closeLightbox()"><i class="fa-solid fa-xmark"></i></button>
  <button class="lb-nav lb-prev" onclick="prevImage()"><i class="fa-solid fa-chevron-left"></i></button>
  <div class="lb-img-wrap"><img id="lbImage" src="" alt="" /></div>
  <button class="lb-nav lb-next" onclick="nextImage()"><i class="fa-solid fa-chevron-right"></i></button>
  <span class="lb-counter" id="lbCounter"></span>
</div>
@endsection

@push('scripts')
<script>
let currentImages = [];
let currentIndex = 0;

function openLightbox(images, index) {
  currentImages = images;
  currentIndex = index;
  updateLightbox();
  document.getElementById('lightbox').classList.add('show');
  document.body.style.overflow = 'hidden';
  document.addEventListener('keydown', lbKeydown);
}

function closeLightbox() {
  document.getElementById('lightbox').classList.remove('show');
  document.body.style.overflow = '';
  document.removeEventListener('keydown', lbKeydown);
}

function updateLightbox() {
  if (!currentImages.length) return;
  const img = currentImages[currentIndex];
  document.getElementById('lbImage').src = img.src || img;
  document.getElementById('lbImage').alt = img.caption || '';
  document.getElementById('lbCounter').textContent = (currentIndex + 1) + ' / ' + currentImages.length;
}

function nextImage() { if (currentIndex < currentImages.length - 1) { currentIndex++; updateLightbox(); } }
function prevImage() { if (currentIndex > 0) { currentIndex--; updateLightbox(); } }
function lbKeydown(e) { if (e.key === 'Escape') closeLightbox(); if (e.key === 'ArrowRight') nextImage(); if (e.key === 'ArrowLeft') prevImage(); }
</script>
@endpush
