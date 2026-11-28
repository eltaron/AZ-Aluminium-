@extends('layouts.app')

@section('title', 'AZ Aluminium | Gallery')
@section('meta_description', 'Browse our gallery of premium aluminium installations. Real projects showcasing verandas, pergolas, glass walls, and doors across Europe.')

@push('styles')
<style>
:root {
    --gallery-overlay: rgba(11, 18, 41, 0.85);
}
.gallery-hero {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 120px 0 80px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.gallery-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(#ffffff0a 1px, transparent 0);
    background-size: 30px 30px;
    pointer-events: none;
}
.gallery-hero .breadcrumb-custom {
    font-size: 14px;
    letter-spacing: 1px;
    margin-bottom: 30px;
}
.gallery-hero .breadcrumb-custom a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: 0.3s;
}
.gallery-hero .breadcrumb-custom a:hover {
    color: #fff;
}
.gallery-hero .breadcrumb-custom span {
    color: #fff;
    font-weight: 600;
}
.gallery-hero h1 {
    font-size: 56px;
    font-weight: 700;
    line-height: 1.1;
}
.gallery-hero .header-accent-txt {
    position: absolute;
    right: -20px;
    top: 20px;
    font-size: 180px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.03);
    letter-spacing: 10px;
    pointer-events: none;
    user-select: none;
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
.gallery-filter-wrap {
    padding: 35px 0;
    background: #fff;
    border-bottom: 1px solid #edf2f7;
    position: sticky;
    top: 72px;
    z-index: 100;
}
.gallery-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}
.gallery-filter .g-f-btn {
    padding: 10px 24px;
    border-radius: 50px;
    border: 1px solid #e2e8f0;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--header-gray);
    cursor: pointer;
    transition: 0.3s;
}
.gallery-filter .g-f-btn:hover {
    border-color: var(--cta-orange);
    color: var(--cta-orange);
}
.gallery-filter .g-f-btn.active {
    background: var(--primary-blue);
    border-color: var(--primary-blue);
    color: #fff;
    box-shadow: 0 4px 15px rgba(27, 64, 94, 0.25);
}
.gallery-grid-wrap {
    padding: 60px 0 100px;
    background: #f8fafc;
}
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-auto-rows: 220px;
    gap: 20px;
}
.gallery-grid .g-item {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.gallery-grid .g-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    z-index: 5;
}
.gallery-grid .g-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.8s cubic-bezier(0.2, 1, 0.3, 1);
}
.gallery-grid .g-item:hover img {
    transform: scale(1.08);
}
.gallery-grid .g-item .g-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, var(--gallery-overlay) 0%, transparent 50%);
    opacity: 0;
    transition: 0.4s;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 25px;
    color: #fff;
}
.gallery-grid .g-item:hover .g-overlay {
    opacity: 1;
}
.gallery-grid .g-item .g-overlay .g-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--footer-orange);
    margin-bottom: 4px;
}
.gallery-grid .g-item .g-overlay .g-title {
    font-size: 17px;
    font-weight: 600;
    margin: 0;
}
.gallery-grid .g-item .g-overlay .g-expand {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    width: 55px;
    height: 55px;
    background: var(--cta-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 8px 25px rgba(165, 61, 0, 0.4);
}
.gallery-grid .g-item:hover .g-overlay .g-expand {
    transform: translate(-50%, -50%) scale(1);
}
.gallery-grid .g-item.wide {
    grid-column: span 2;
}
.gallery-grid .g-item.tall {
    grid-row: span 2;
}
.gallery-grid .g-item.big {
    grid-column: span 2;
    grid-row: span 2;
}
.gallery-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(0, 0, 0, 0.92);
    backdrop-filter: blur(12px);
}
.gallery-lightbox.open {
    display: flex;
    align-items: center;
    justify-content: center;
}
.gallery-lightbox .lb-close {
    position: fixed;
    top: 25px;
    right: 25px;
    width: 50px;
    height: 50px;
    background: var(--cta-orange);
    border: none;
    border-radius: 50%;
    color: #fff;
    font-size: 22px;
    cursor: pointer;
    z-index: 10;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.gallery-lightbox .lb-close:hover {
    transform: rotate(90deg) scale(1.1);
}
.gallery-lightbox .lb-img-wrap {
    max-width: 85vw;
    max-height: 85vh;
    position: relative;
}
.gallery-lightbox .lb-img-wrap img {
    max-width: 100%;
    max-height: 85vh;
    border-radius: 16px;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
    border: 2px solid rgba(255, 255, 255, 0.08);
    display: block;
}
.gallery-lightbox .lb-nav {
    position: fixed;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    left: 0;
    display: flex;
    justify-content: space-between;
    pointer-events: none;
    padding: 0 20px;
}
.gallery-lightbox .lb-nav button {
    pointer-events: all;
    width: 55px;
    height: 55px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.gallery-lightbox .lb-nav button:hover {
    background: var(--cta-orange);
    border-color: var(--cta-orange);
}
.gallery-lightbox .lb-counter {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    color: rgba(255, 255, 255, 0.5);
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 2px;
    background: rgba(0, 0, 0, 0.4);
    padding: 8px 20px;
    border-radius: 50px;
    backdrop-filter: blur(8px);
}
.gallery-lightbox .lb-caption {
    position: fixed;
    bottom: 85px;
    left: 50%;
    transform: translateX(-50%);
    color: #fff;
    font-size: 16px;
    font-weight: 500;
    text-align: center;
    max-width: 500px;
    background: rgba(0, 0, 0, 0.4);
    padding: 12px 28px;
    border-radius: 14px;
    backdrop-filter: blur(8px);
}
.gallery-cta {
    padding: 80px 0;
    background: #fff;
}
.gallery-cta .cta-card {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 70px 50px;
    border-radius: 24px;
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gallery-cta .cta-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(#ffffff0a 1px, transparent 0);
    background-size: 25px 25px;
    pointer-events: none;
}
.gallery-cta .cta-card h2 {
    font-size: 36px;
    font-weight: 700;
    position: relative;
    z-index: 1;
}
.gallery-cta .cta-card p {
    opacity: 0.8;
    max-width: 550px;
    margin: 15px auto 30px;
    position: relative;
    z-index: 1;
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
@media (max-width: 1199px) {
    .gallery-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 991px) {
    .gallery-hero { padding: 80px 0 50px; }
    .gallery-hero h1 { font-size: 34px; }
    .gallery-hero .header-accent-txt { font-size: 100px; right: -10px; top: 40px; }
    .gallery-filter-wrap { position: static; }
    .gallery-grid { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 180px; }
    .gallery-cta .cta-card { padding: 40px 25px; }
    .gallery-cta .cta-card h2 { font-size: 28px; }
    .gallery-lightbox .lb-nav { padding: 0 10px; }
    .gallery-lightbox .lb-nav button { width: 42px; height: 42px; font-size: 16px; }
    .gallery-lightbox .lb-caption { bottom: 75px; font-size: 14px; max-width: 85%; }
}
@media (max-width: 576px) {
    .gallery-grid { grid-template-columns: 1fr 1fr; grid-auto-rows: 140px; gap: 10px; }
    .gallery-grid .g-item.big,
    .gallery-grid .g-item.wide { grid-column: span 1; grid-row: span 1; }
    .gallery-grid .g-item.tall { grid-row: span 1; }
}
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="gallery-hero">
    <div class="header-accent-txt">{{ __('frontend.static.pages_gallery.gallery') }}</div>
    <div class="container px-lg-5">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.nav.gallery') }}</span>
        </div>
        <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.gallery.hero_subtitle') }}</span>
        <h1>
            {{ __('frontend.gallery.hero_title_1') }}<br />
            <span style="color: var(--footer-orange)">{{ __('frontend.gallery.hero_title_2') }}</span>
        </h1>
        <p class="opacity-75 mt-3 fs-5" style="max-width: 580px">
            {{ __('frontend.gallery.hero_desc') }}
        </p>
    </div>
</section>

<!-- Filter -->
<section class="gallery-filter-wrap">
    <div class="container px-lg-5">
        <div class="gallery-filter">
            <button class="g-f-btn active" data-filter="all" onclick="filterGallery('all', this)">
                <i class="fa-solid fa-th-large me-1"></i> {{ __('frontend.gallery.all') }}
            </button>
            @foreach($categories as $cat)
            <button class="g-f-btn" data-filter="{{ $cat }}" onclick="filterGallery('{{ $cat }}', this)">
                <i class="fa-solid fa-{{ $cat === 'pergola' ? 'umbrella' : ($cat === 'veranda' ? 'tree' : ($cat === 'doors' ? 'door-open' : ($cat === 'glass' ? 'glasses' : ($cat === 'shutters' ? 'blind' : 'image')))) }} me-1"></i> {{ Lang::has('categories.gallery.' . $cat) ? __('categories.gallery.' . $cat) : Str::headline($cat) }}
            </button>
            @endforeach
        </div>
    </div>
</section>

<!-- Grid -->
<section class="gallery-grid-wrap">
    <div class="container px-lg-5">
        <div class="gallery-grid" id="galleryGrid">
            @forelse($items as $item)
            @php
            $sizes = ['big', 'tall', 'wide', ''];
            $sizeClass = $item->is_featured ? 'big' : $sizes[$loop->index % 4];
            @endphp
            <div class="g-item {{ $sizeClass }} reveal" data-category="{{ $item->category ?? 'all' }}">
                <img src="{{ $item->getFirstMediaUrl('gallery_images') ?: $item->getFirstMediaUrl('gallery_thumbnails') ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=800' }}" alt="{{ $item->title ?? '' }}" />
                <div class="g-overlay">
                    <span class="g-expand"><i class="fa-solid fa-expand"></i></span>
                    <span class="g-label">{{ $item->category ? (Lang::has('categories.gallery.' . $item->category) ? __('categories.gallery.' . $item->category) : Str::headline($item->category)) : __('categories.faq.installation') }}</span>
                    <h4 class="g-title">{{ $item->title ?? 'AZ Aluminium Project' }}</h4>
                </div>
            </div>
            @empty
            <div class="g-item big reveal" data-category="all">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1200" alt="Placeholder" />
                <div class="g-overlay"><span class="g-expand"><i class="fa-solid fa-expand"></i></span><span class="g-label">Installation</span><h4 class="g-title">AZ Aluminium Project</h4></div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="gallery-lightbox" id="galleryLightbox">
    <button class="lb-close" onclick="closeLightbox()">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="lb-nav">
        <button onclick="navigateLightbox(-1)"><i class="fa-solid fa-chevron-left"></i></button>
        <button onclick="navigateLightbox(1)"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
    <div class="lb-img-wrap">
        <img src="" id="lbImage" alt="Gallery Image" />
    </div>
    <div class="lb-caption" id="lbCaption"></div>
    <div class="lb-counter" id="lbCounter"></div>
</div>

<!-- CTA -->
<section class="gallery-cta">
    <div class="container px-lg-5 reveal">
        <div class="cta-card">
            <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.static.pages_gallery.get_inspired') }}</span>
            <h2>{{ __('frontend.static.pages_gallery.ready_to_create_your_own_masterpiece') }}</h2>
            <p>{{ __('frontend.static.pages_gallery.let_our_team_bring_your_vision_to_life') }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('quote') }}" class="btn btn-quote btn-lg px-5 py-3">
                    {{ __('frontend.nav.quote') }} <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
                <a href="{{ \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804' }}" target="_blank" class="btn btn-quote btn-lg px-5 py-3" style="background: #25d366; border-radius: 50px">
                    <i class="fa-brands fa-whatsapp me-2"></i> {{ __('frontend.static.pages_gallery.chat_on_whatsapp') }}
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const galleryItems = document.querySelectorAll("#galleryGrid .g-item");
let currentLightboxIndex = -1;

galleryItems.forEach((item, i) => {
    item.addEventListener("click", () => openLightbox(i));
});

function filterGallery(category, btn) {
    document.querySelectorAll(".g-f-btn").forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    galleryItems.forEach((item) => {
        if (category === "all" || item.dataset.category === category) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }
    });
}

function openLightbox(index) {
    const visibleItems = Array.from(galleryItems).filter((el) => el.style.display !== "none");
    const actualIndex = visibleItems.indexOf(galleryItems[index]);
    currentLightboxIndex = actualIndex >= 0 ? actualIndex : 0;
    updateLightbox(visibleItems);
    document.getElementById("galleryLightbox").classList.add("open");
    document.body.style.overflow = "hidden";
}

function closeLightbox() {
    document.getElementById("galleryLightbox").classList.remove("open");
    document.body.style.overflow = "";
}

function navigateLightbox(dir) {
    const visibleItems = Array.from(galleryItems).filter((el) => el.style.display !== "none");
    currentLightboxIndex = (currentLightboxIndex + dir + visibleItems.length) % visibleItems.length;
    updateLightbox(visibleItems);
}

function updateLightbox(visibleItems) {
    const item = visibleItems[currentLightboxIndex];
    const img = item.querySelector("img");
    const label = item.querySelector(".g-label");
    const title = item.querySelector(".g-title");
    document.getElementById("lbImage").src = img.src;
    document.getElementById("lbCaption").textContent = (label ? label.textContent + " · " : "") + (title ? title.textContent : "");
    document.getElementById("lbCounter").textContent = currentLightboxIndex + 1 + " / " + visibleItems.length;
}

document.addEventListener("keydown", (e) => {
    if (!document.getElementById("galleryLightbox").classList.contains("open")) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowLeft") navigateLightbox(-1);
    if (e.key === "ArrowRight") navigateLightbox(1);
});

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
