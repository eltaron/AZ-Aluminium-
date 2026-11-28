@extends('layouts.technician')

@section('title', __('frontend.technician.projects.title'))

@push('styles')
<style>
  .pj-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
  .pj-stat { background: #fff; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,.04); display: flex; align-items: center; gap: 14px; transition: .35s; }
  .pj-stat:hover { box-shadow: 0 6px 24px rgba(0,0,0,.06); transform: translateY(-2px); }
  .pj-stat .ps-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .pj-stat .ps-icon.c1 { background: linear-gradient(135deg,#f0fdf4,#d1fae5); color: var(--t-success); }
  .pj-stat .ps-icon.c2 { background: linear-gradient(135deg,#ecfeff,#cffafe); color: var(--t-accent); }
  .pj-stat .ps-icon.c3 { background: linear-gradient(135deg,#fffbeb,#fef3c7); color: var(--t-warning); }
  .pj-stat .ps-icon.c4 { background: linear-gradient(135deg,#faf5ff,#f3e8ff); color: #8b5cf6; }
  .pj-stat .ps-num { font-size: 24px; font-weight: 700; color: var(--t-primary); line-height: 1; }
  .pj-stat .ps-lbl { font-size: 11px; color: #64748b; }
  .pj-filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
  .pj-filters .pf-btn { padding: 9px 20px; border-radius: 20px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: .3s; background: #f1f5f9; color: #64748b; display: flex; align-items: center; gap: 6px; }
  .pj-filters .pf-btn i { font-size: 13px; }
  .pj-filters .pf-btn:hover { background: #e2e8f0; }
  .pj-filters .pf-btn.active { background: linear-gradient(135deg,var(--t-accent),#06b6d4); color: #fff; box-shadow: 0 3px 10px rgba(8,145,178,.25); }
  .pj-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
  .pj-card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.04); transition: all .4s cubic-bezier(.4,0,.2,1); cursor: pointer; position: relative; }
  .pj-card:hover { box-shadow: 0 12px 48px rgba(0,0,0,.08); transform: translateY(-6px); }
  .pj-card .pjc-head { height: 130px; display: flex; align-items: flex-end; padding: 14px; justify-content: flex-start; position: relative; overflow: hidden; }
  .pj-card .pjc-head::after { content: ''; position: absolute; inset: 0; background: linear-gradient(transparent 40%, rgba(0,0,0,.55)); }
  .pj-card .pjc-head .pjc-badge { padding: 5px 16px; border-radius: 20px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
  .pj-card .pjc-head .pjc-badge.go { background: rgba(8,145,178,.25); color: #fff; border: 1px solid rgba(255,255,255,.15); }
  .pj-card .pjc-head .pjc-badge.done { background: rgba(16,185,129,.25); color: #fff; border: 1px solid rgba(255,255,255,.15); }
  .pj-card .pjc-head .pjc-badge.hold { background: rgba(245,158,11,.25); color: #fff; border: 1px solid rgba(255,255,255,.15); }
  .pj-card .pjc-head .pjc-badge.wait { background: rgba(59,130,246,.25); color: #fff; border: 1px solid rgba(255,255,255,.15); }
  .pj-card .pjc-body { padding: 20px 22px 22px; }
  .pj-card .pjc-body h4 { font-size: 16px; font-weight: 600; color: var(--t-primary); margin: 0 0 2px; }
  .pj-card .pjc-body .pjc-client { font-size: 12px; color: #64748b; margin: 0 0 2px; display: flex; align-items: center; gap: 4px; }
  .pj-card .pjc-body .pjc-client i { color: var(--t-accent); font-size: 10px; }
  .pj-card .pjc-body .pjc-loc { font-size: 12px; color: #94a3b8; margin: 0 0 16px; display: flex; align-items: center; gap: 4px; }
  .pj-card .pjc-body .pjc-loc i { color: var(--t-accent); font-size: 10px; }
  .pj-card .pjc-body .pjc-progress { margin-bottom: 14px; }
  .pj-card .pjc-body .pjc-progress .pjc-pbar { height: 6px; background: #e2e8f0; border-radius: 10px; overflow: hidden; }
  .pj-card .pjc-body .pjc-progress .pjc-pbar .pjc-pfill { height: 100%; border-radius: 10px; background: linear-gradient(90deg,var(--t-accent),#06b6d4); transition: width .8s cubic-bezier(.4,0,.2,1); }
  .pj-card .pjc-body .pjc-progress .pjc-plbl { display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; margin-top: 4px; }
  .pj-card .pjc-body .pjc-foot { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid #f1f5f9; }
  .pj-card .pjc-body .pjc-foot .pjc-days { font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 4px; }
  .pj-card .pjc-body .pjc-foot .pjc-days i { font-size: 11px; color: var(--t-accent); }
  .pj-card .pjc-body .pjc-foot .pjc-days.urgent { color: var(--t-danger); }
  .pj-card .pjc-body .pjc-foot .pjc-days.urgent i { color: var(--t-danger); }
  .pj-card .pjc-body .pjc-foot .pjc-link { font-size: 12px; color: var(--t-accent); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px; transition: .2s; }
  .pj-card .pjc-body .pjc-foot .pjc-link:hover { gap: 8px; }

  @media (max-width:992px) { .pj-stats { grid-template-columns: repeat(2,1fr); } .pj-grid { grid-template-columns: repeat(2,1fr); } }
  @media (max-width:576px) { .pj-stats { grid-template-columns: 1fr; } .pj-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="ph-left">
            <h2>{{ __('frontend.static.technician_projects.assigned_projects') }}</h2>
            <p>{{ __('frontend.technician.projects.subtitle') }}</p>
        </div>
        <div class="ph-badge"><i class="fa-solid fa-hard-hat"></i> {{ $projects->total() }} {{ __('frontend.technician.projects.total') }}</div>
    </div>

    <div class="pj-stats">
        <div class="pj-stat">
            <div class="ps-icon c1"><i class="fa-solid fa-check-circle"></i></div>
            <div><span class="ps-num">{{ $projects->where('status', 'completed')->count() }}</span><br><span class="ps-lbl">{{ __('frontend.technician.projects.completed') }}</span></div>
        </div>
        <div class="pj-stat">
            <div class="ps-icon c2"><i class="fa-solid fa-rotate"></i></div>
            <div><span class="ps-num">{{ $projects->where('status', 'in_progress')->count() }}</span><br><span class="ps-lbl">{{ __('frontend.technician.projects.in_progress') }}</span></div>
        </div>
        <div class="pj-stat">
            <div class="ps-icon c3"><i class="fa-solid fa-pause-circle"></i></div>
            <div><span class="ps-num">{{ $projects->where('status', 'on_hold')->count() }}</span><br><span class="ps-lbl">{{ __('frontend.technician.projects.on_hold') }}</span></div>
        </div>
        <div class="pj-stat">
            <div class="ps-icon c4"><i class="fa-solid fa-clock"></i></div>
            <div><span class="ps-num">{{ $projects->where('status', 'scheduled')->count() }}</span><br><span class="ps-lbl">{{ __('frontend.technician.projects.scheduled') }}</span></div>
        </div>
    </div>

    <div class="pj-filters">
        <button class="pf-btn active" onclick="filterProjects(this,'all')"><i class="fa-solid fa-list"></i> {{ __('frontend.technician.projects.all_projects') }}</button>
        <button class="pf-btn" onclick="filterProjects(this,'in_progress')"><i class="fa-solid fa-rotate"></i> {{ __('frontend.technician.projects.in_progress') }}</button>
        <button class="pf-btn" onclick="filterProjects(this,'completed')"><i class="fa-solid fa-check"></i> {{ __('frontend.technician.projects.completed') }}</button>
        <button class="pf-btn" onclick="filterProjects(this,'on_hold')"><i class="fa-solid fa-pause"></i> {{ __('frontend.technician.projects.on_hold') }}</button>
    </div>

    <div class="pj-grid">
        @forelse($projects as $project)
        @php
            $badgeClass = match($project->status) {
                'completed' => 'done',
                'on_hold' => 'hold',
                'scheduled' => 'wait',
                default => 'go'
            };
            $statusLabel = ucfirst(str_replace('_', ' ', $project->status ?? 'in_progress'));
        @endphp
        <div class="pj-card" onclick="location.href='{{ route('technician.project-detail', ['id' => $project->id]) }}'">
            <div class="pjc-head" style="background-image:url('{{ $project->cover_image ?: ($project->image ?: asset('front/images/hero.jfif')) }}');background-size:cover;background-position:center">
                <span class="pjc-badge {{ $badgeClass }}" style="position:relative;z-index:1">{{ $statusLabel }}</span>
            </div>
            <div class="pjc-body">
                <h4>{{ $project->name }}</h4>
                <p class="pjc-client"><i class="fa-solid fa-user"></i> {{ $project->customer?->contact_name ?? $project->customer?->company_name ?? 'N/A' }}</p>
                <p class="pjc-loc"><i class="fa-solid fa-location-dot"></i> {{ $project->location ?? $project->customer?->address ?? 'N/A' }}</p>
                <div class="pjc-progress">
                    <div class="pjc-pbar"><div class="pjc-pfill" style="width:{{ $project->progress ?? 0 }}%"></div></div>
                    <div class="pjc-plbl">
                        <span>{{ $project->progress ?? 0 }}%</span>
                        <span>{{ $project->days_left ? $project->days_left.' '.__('frontend.technician.projects.days_left') : ($project->status === 'completed' ? 'Completed' : ($project->status === 'scheduled' ? 'Not Started' : 'N/A')) }}</span>
                    </div>
                </div>
                <div class="pjc-foot">
                    @php
                        $isUrgent = isset($project->days_left) && $project->days_left <= 7 && $project->status !== 'completed';
                    @endphp
                    <span class="pjc-days {{ $isUrgent ? 'urgent' : '' }}">
                        <i class="fa-solid {{ $project->status === 'completed' ? 'fa-check-circle' : 'fa-clock' }}" style="{{ $project->status === 'completed' ? 'color:var(--t-success)' : '' }}"></i>
                        {{ $project->days_left ? $project->days_left.' days' : ($project->status === 'completed' ? __('frontend.technician.projects.done') : '—') }}
                    </span>
                    <a href="{{ route('technician.project-detail', ['id' => $project->id]) }}" class="pjc-link">{{ __('frontend.static.technician_projects.details') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:60px 20px;color:#94a3b8;grid-column:1/-1;">
            <i class="fa-solid fa-hard-hat" style="font-size:48px;display:block;margin-bottom:12px;"></i>
            <p>{{ __('frontend.technician.projects.no_projects') }}</p>
        </div>
        @endforelse
    </div>

    <div style="margin-top:24px;">
        {{ $projects->links() }}
    </div>
</div>

<footer class="t-footer">
    <div class="footer-inner">
        <div class="fi-copy"><i class="fa-solid fa-hard-hat"></i> &copy; {{ date('Y') }} AZ Aluminium. {{ __('frontend.footer.rights') }}</div>
        <div class="fi-links"><a href="{{ route('privacy-policy') }}">{{ __('frontend.nav.privacy') }}</a><span class="fi-dot"></span><a href="{{ route('terms') }}">{{ __('frontend.nav.terms') }}</a><span class="fi-dot"></span><a href="{{ route('contact') }}">{{ __('frontend.footer.support') }}</a></div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
  const projectData = @json($projects->items());

  function filterProjects(el, f) {
    document.querySelectorAll('.pf-btn').forEach(x => x.classList.remove('active'));
    el.classList.add('active');
    const cards = document.querySelectorAll('.pj-card');
    cards.forEach((card, i) => {
      if (i >= projectData.length) return;
      const show = f === 'all' || projectData[i].status === f;
      card.style.display = show ? '' : 'none';
    });
  }
</script>
@endpush
