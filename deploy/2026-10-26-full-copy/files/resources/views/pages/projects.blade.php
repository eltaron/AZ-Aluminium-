@extends('layouts.app')

@section('title', 'AZ Aluminium | Our Projects')
@section('meta_description', 'Explore real installations and success stories by AZ Aluminium. From luxury villas to commercial spaces across Germany, Belgium, and the Netherlands.')

@push('styles')
<style>
  .projects-header-section {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 120px 0 80px;
    color: white;
    position: relative;
    overflow: hidden;
  }
  .projects-header-section::before {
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
  .projects-header-section .breadcrumb-custom { font-size: 14px; letter-spacing: 1px; margin-bottom: 30px; }
  .projects-header-section .breadcrumb-custom a { color: rgba(255,255,255,0.6); text-decoration: none; transition: 0.3s; }
  .projects-header-section .breadcrumb-custom a:hover { color: #fff; }
  .projects-header-section .breadcrumb-custom span { color: #fff; font-weight: 600; }
  .projects-header-section h1 { font-size: 56px; font-weight: 700; line-height: 1.1; }
  .projects-header-section .header-accent-txt {
    position: absolute; right: -20px; top: 20px; font-size: 180px; font-weight: 800;
    color: rgba(255,255,255,0.03); line-height: 1; pointer-events: none; user-select: none; letter-spacing: 10px;
  }
  .projects-header-section .header-stats { display: flex; gap: 40px; margin-top: 35px; }
  .projects-header-section .header-stats .hs-item { text-align: center; }
  .projects-header-section .header-stats .hs-num { font-size: 32px; font-weight: 700; color: var(--footer-orange); display: block; line-height: 1; }
  .projects-header-section .header-stats .hs-label { font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px; }
  .projects-filter-section { padding: 40px 0 20px; background: #fff; border-bottom: 1px solid #edf2f7; position: sticky; top: 72px; z-index: 100; }
  .projects-filter-section .filter-container { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: center; }
  .filter-btn { padding: 10px 22px; border-radius: 50px; border: 1px solid #e2e8f0; background: #fff; font-size: 13px; font-weight: 600; color: var(--header-gray); cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; }
  .filter-btn:hover { border-color: var(--cta-orange); color: var(--cta-orange); }
  .filter-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }
  .projects-grid-section { padding: 60px 0 100px; background: #fff; }
  .projects-masonry { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
  .project-card { border-radius: 24px; overflow: hidden; position: relative; cursor: pointer; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #edf2f7; transition: 0.5s cubic-bezier(0.165,0.84,0.44,1); background: #fff; }
  .project-card:hover { transform: translateY(-12px); box-shadow: 0 30px 60px rgba(0,0,0,0.1); border-color: transparent; }
  .project-card .card-img-wrap { height: 280px; overflow: hidden; position: relative; }
  .project-card .card-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: 1s cubic-bezier(0.2,1,0.3,1); }
  .project-card:hover .card-img-wrap img { transform: scale(1.08); }
  .project-card .card-category { position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.9); backdrop-filter: blur(8px); padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 700; color: var(--primary-blue); text-transform: uppercase; letter-spacing: 0.5px; z-index: 2; }
  .project-card .card-body { padding: 22px 24px 24px; }
  .project-card .card-body .proj-location { font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--cta-orange); font-weight: 600; margin-bottom: 6px; display: block; }
  .project-card .card-body .proj-location i { margin-right: 6px; }
  .project-card .card-body h3 { font-size: 20px; font-weight: 700; color: var(--primary-blue); margin-bottom: 8px; }
  .project-card .card-body p { font-size: 14px; color: var(--header-gray); margin-bottom: 0; line-height: 1.6; }
  .project-card .card-body .proj-tags { margin-top: 14px; display: flex; flex-wrap: wrap; gap: 6px; }
  .project-card .card-body .proj-tags span { font-size: 11px; background: #f1f4f9; padding: 4px 12px; border-radius: 50px; color: var(--header-gray); font-weight: 500; }
  .project-card.featured { grid-column: span 2; grid-row: span 2; }
  .project-card.featured .card-img-wrap { height: 400px; }
  .project-card.featured .card-body h3 { font-size: 26px; }
  .project-card.featured .card-body p { font-size: 15px; }
  .highlight-badge { position: absolute; top: 15px; right: 15px; background: var(--cta-orange); color: #fff; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; padding: 6px 14px; border-radius: 50px; z-index: 2; }
  .projects-cta-section { padding: 80px 0; background: #f8fafc; }
  .projects-cta-section .cta-inner { background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%); padding: 70px 50px; border-radius: 24px; color: #fff; text-align: center; position: relative; overflow: hidden; }
  .projects-cta-section .cta-inner::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(#ffffff0a 1px, transparent 0); background-size: 25px 25px; pointer-events: none; }
  .projects-cta-section .cta-inner h2 { font-size: 36px; font-weight: 700; position: relative; z-index: 1; }
  .projects-cta-section .cta-inner p { opacity: 0.8; max-width: 550px; margin: 15px auto 30px; position: relative; z-index: 1; }
  .section-subtitle { font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 3px; color: var(--cta-orange); display: block; margin-bottom: 8px; }
  .reveal { opacity: 0; transform: translateY(40px); transition: all 1s cubic-bezier(0.17,0.67,0.83,0.67); }
  .reveal.active { opacity: 1; transform: translateY(0); }
  @media (max-width: 1199px) { .projects-masonry { grid-template-columns: repeat(2, 1fr); } .project-card.featured { grid-column: span 2; } }
  @media (max-width: 991px) {
    .projects-header-section { padding: 80px 0 50px; }
    .projects-header-section h1 { font-size: 34px; }
    .projects-header-section .header-accent-txt { font-size: 100px; right: -10px; top: 40px; }
    .projects-header-section .header-stats { gap: 20px; flex-wrap: wrap; }
    .projects-header-section .header-stats .hs-num { font-size: 26px; }
    .projects-filter-section { position: static; top: auto; }
    .projects-masonry { grid-template-columns: 1fr; }
    .project-card.featured { grid-column: span 1; }
    .project-card.featured .card-img-wrap { height: 280px; }
    .projects-cta-section .cta-inner { padding: 40px 25px; }
    .projects-cta-section .cta-inner h2 { font-size: 28px; }
  }
</style>
@endpush

@section('content')
<main>
  <section class="projects-header-section">
    <div class="header-accent-txt">{{ __('frontend.static.pages_projects.works') }}</div>
    <div class="container px-lg-5">
      <div class="breadcrumb-custom"><a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.nav.projects') }}</span></div>
      <div class="row align-items-center">
        <div class="col-lg-8">
          <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.projects.hero_subtitle') }}</span>
          <h1>{{ __('frontend.projects.hero_title_1') }} <br /><span style="color: var(--footer-orange)">{{ __('frontend.projects.hero_title_2') }}</span></h1>
          <p class="opacity-75 mt-3 fs-5" style="max-width: 580px">{{ __('frontend.projects.hero_desc') }}</p>
          <div class="header-stats">
            <div class="hs-item"><span class="hs-num">50+</span><span class="hs-label">{{ __('frontend.projects.stat_projects') }}</span></div>
            <div class="hs-item"><span class="hs-num">3</span><span class="hs-label">{{ __('frontend.projects.stat_countries') }}</span></div>
            <div class="hs-item"><span class="hs-num">10+</span><span class="hs-label">{{ __('frontend.projects.stat_years') }}</span></div>
          </div>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block">
          <div class="border rounded-4 p-4" style="border-style: dashed !important; border-color: rgba(255,255,255,0.2) !important;">
            <i class="fa-solid fa-medal fs-1 mb-3 text-white-50"></i>
            <h6 class="fw-bold mb-1">{{ __('frontend.projects.hero_badge_title') }}</h6>
            <p class="small text-white-50 mb-0">{{ __('frontend.projects.hero_badge_text') }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="projects-filter-section">
    <div class="container px-lg-5">
      <div class="filter-container">
        @php $activeCategory = request('category', 'all'); @endphp
        <a class="filter-btn {{ $activeCategory === 'all' ? 'active' : '' }}" href="{{ route('projects') }}"><i class="fa-solid fa-th-large me-1"></i> {{ __('frontend.projects.filter_all') }}</a>
        <a class="filter-btn {{ $activeCategory === 'veranda' ? 'active' : '' }}" href="{{ route('projects', ['category' => 'veranda']) }}"><i class="fa-solid fa-tree me-1"></i> {{ __('frontend.projects.filter_veranda') }}</a>
        <a class="filter-btn {{ $activeCategory === 'pergola' ? 'active' : '' }}" href="{{ route('projects', ['category' => 'pergola']) }}"><i class="fa-solid fa-umbrella me-1"></i> {{ __('frontend.projects.filter_pergola') }}</a>
        <a class="filter-btn {{ $activeCategory === 'doors' ? 'active' : '' }}" href="{{ route('projects', ['category' => 'doors']) }}"><i class="fa-solid fa-door-open me-1"></i> {{ __('frontend.projects.filter_doors') }}</a>
        <a class="filter-btn {{ $activeCategory === 'glass' ? 'active' : '' }}" href="{{ route('projects', ['category' => 'glass']) }}"><i class="fa-solid fa-glasses me-1"></i> {{ __('frontend.projects.filter_glass') }}</a>
        <a class="filter-btn {{ $activeCategory === 'shutters' ? 'active' : '' }}" href="{{ route('projects', ['category' => 'shutters']) }}"><i class="fa-solid fa-blind me-1"></i> {{ __('frontend.projects.filter_shutters') }}</a>
      </div>
    </div>
  </section>
@php
if (! function_exists('projectCategory')) {
function projectCategory($name) {
    $n = strtolower($name);
    if (str_contains($n, 'pergola')) return 'pergola';
    if (str_contains($n, 'veranda') || str_contains($n, 'winter garden') || str_contains($n, 'garden')) return 'veranda';
    if (str_contains($n, 'glass') || str_contains($n, 'wall') || str_contains($n, 'slider')) return 'glass';
    if (str_contains($n, 'door') || str_contains($n, 'garage') || str_contains($n, 'entrance')) return 'doors';
    if (str_contains($n, 'shutter') || str_contains($n, 'blind')) return 'shutters';
    return 'all';
}
}
@endphp
  <section class="projects-grid-section">
    <div class="container px-lg-5">
      <div class="projects-masonry" id="projectsGrid">
        @forelse($projects as $project)
        @php $cat = projectCategory($project->name); @endphp
        <div class="project-card {{ $loop->first ? 'featured reveal' : 'reveal' }}" data-category="{{ $cat }}" onclick="location.href='{{ route('project-detail', $project->id) }}'">
          <div class="card-img-wrap">
            <img src="{{ $project->cover_image ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1200' }}" alt="{{ $project->name }}" />
            <span class="card-category">{{ $project->status ?? 'Completed' }}</span>
            @if($loop->first)<span class="highlight-badge"><i class="fa-solid fa-star me-1"></i> {{ __('frontend.static.pages_projects.featured') }}</span>@endif
          </div>
          <div class="card-body">
            <span class="proj-location"><i class="fa-solid fa-location-dot"></i> {{ strtoupper($project->location ?? 'NETHERLANDS') }}</span>
            <h3>{{ $project->name }}</h3>
            <p>{{ $project->description ? str($project->description)->limit(120) : 'A premium AZ Aluminium installation.' }}</p>
          </div>
        </div>
        @empty
        <div class="col-12 text-center py-5" style="grid-column: 1 / -1;">
          <i class="fa-solid fa-diagram-project fs-1 text-muted opacity-25 mb-3"></i>
          <h4 class="fw-bold" style="color: var(--primary-blue);">{{ __('frontend.static.pages_projects.no_projects_to_show_yet') }}</h4>
          <p class="text-muted mb-4">{{ __('frontend.static.pages_projects.our_portfolio_is_being_updated_please_c') }}</p>
          <a href="{{ route('quote') }}" class="btn btn-quote px-4 py-2">{{ __('frontend.nav.quote') }}</a>
        </div>
        @endforelse
      </div>
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-5">
        <div class="text-muted small" style="font-size:13px;font-weight:600;">
          <i class="fa-solid fa-diagram-project me-1 opacity-50"></i>
          {{ __('frontend.projects.showing') }} <strong>{{ $projects->firstItem() ?? 0 }}</strong>–<strong>{{ $projects->lastItem() ?? 0 }}</strong>
          {{ __('frontend.projects.of') }} <strong>{{ $projects->total() }}</strong>
        </div>
        <div class="pagination-wrap">{{ $projects->links() }}</div>
      </div>
    </div>
  </section>
  <section class="projects-cta-section">
    <div class="container px-lg-5 reveal">
      <div class="cta-inner">
        <span class="section-subtitle" style="color: var(--footer-orange)">{{ __('frontend.static.pages_projects.start_your_project') }}</span>
        <h2>{{ __('frontend.static.pages_projects.want_to_see_your_home_in_our_portfolio') }}</h2>
        <p>{{ __('frontend.static.pages_projects.get_a_free_consultation_and_quotation_fr') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ route('quote') }}" class="btn btn-quote btn-lg px-5 py-3">{{ __('frontend.nav.quote') }} <i class="fa-solid fa-arrow-right ms-2"></i></a>
          <a href="{{ \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804' }}" target="_blank" class="btn btn-quote btn-lg px-5 py-3" style="background: #25d366; border-radius: 50px"><i class="fa-brands fa-whatsapp me-2"></i> {{ __('frontend.static.pages_projects.chat_on_whatsapp') }}</a>
        </div>
      </div>
    </div>
  </section>
</main>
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
