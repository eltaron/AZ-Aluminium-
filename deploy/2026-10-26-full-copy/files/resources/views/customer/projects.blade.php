@extends('layouts.customer')

@section('title', __('frontend.customer.projects.title'))

@push('styles')
<style>
    .summary-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .summary-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 22px; transition: .3s; }
    .summary-card .sc-label { font-size: 12px; color: #64748b; font-weight: 500; }
    .summary-card .sc-value { font-size: 22px; font-weight: 700; color: var(--primary-blue); margin-top: 4px; }
    .summary-card .sc-icon { float: right; font-size: 22px; color: #e2e8f0; }
    .controls-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
    .controls-bar .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
    .controls-bar .filter-group .fil-btn { padding: 10px 20px; border-radius: 50px; border: 2px solid #e2e8f0; background: #fff; font-size: 13px; font-weight: 500; color: #64748b; cursor: pointer; transition: .25s; }
    .controls-bar .filter-group .fil-btn:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
    .controls-bar .filter-group .fil-btn.active { background: var(--primary-blue); border-color: var(--primary-blue); color: #fff; }
    .project-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; overflow: hidden; transition: .3s; cursor: pointer; }
    .project-card:hover { border-color: var(--primary-blue); box-shadow: 0 6px 24px rgba(0,0,0,0.04); }
    .project-card .pc-img { height: 180px; background: #e2e8f0; position: relative; overflow: hidden; }
    .project-card .pc-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .project-card:hover .pc-img img { transform: scale(1.05); }
    .project-card .pc-img .pc-badge { position: absolute; top: 12px; right: 12px; padding: 5px 14px; border-radius: 50px; font-size: 11px; font-weight: 600; }
    .pc-badge.active { background: #cce5ff; color: #004085; }
    .pc-badge.completed { background: #d4edda; color: #155724; }
    .pc-badge.pending { background: #fff3cd; color: #856404; }
    .pc-badge.on-hold { background: #e2e8f0; color: #64748b; }
    .pc-badge.in_progress { background: #cce5ff; color: #004085; }
    .pc-badge.planned { background: #e2e8f0; color: #64748b; }
    .project-card .pc-body { padding: 20px 24px 24px; }
    .project-card .pc-body .pc-ref { font-size: 12px; color: #94a3b8; margin-bottom: 4px; }
    .project-card .pc-body h5 { font-weight: 600; color: var(--primary-blue); margin: 0 0 6px; font-size: 17px; }
    .project-card .pc-body .pc-location { font-size: 13px; color: #64748b; margin-bottom: 14px; display: flex; align-items: center; gap: 6px; }
    .project-card .pc-body .pc-progress { margin-bottom: 14px; }
    .project-card .pc-body .pc-progress .pcp-bar { height: 5px; border-radius: 50px; background: #e2e8f0; overflow: hidden; }
    .project-card .pc-body .pc-progress .pcp-bar .pcp-fill { height: 100%; border-radius: 50px; background: var(--primary-blue); transition: width .6s; }
    .project-card .pc-body .pc-progress .pcp-label { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-top: 4px; }
    .project-card .pc-body .pc-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #64748b; }
    .project-card .pc-body .pc-footer .pc-view { color: var(--primary-blue); font-weight: 600; text-decoration: none; }
    .project-card .pc-body .pc-footer .pc-view i { font-size: 10px; margin-left: 4px; transition: .2s; }
    .project-card:hover .pc-footer .pc-view i { transform: translateX(3px); }
    @media (max-width: 576px) {
        .controls-bar { flex-direction: column; align-items: stretch; }
        .project-card .pc-img { height: 150px; }
    }
</style>
@endpush

@php
    $projectsData = $projects->items();
    $totalOverall = $projects->total();
    $activeCount = count(array_filter($projectsData, fn($p) => in_array($p->status, ['active', 'in_progress'])));
    $completedCount = count(array_filter($projectsData, fn($p) => $p->status === 'completed'));

    $projectsJson = $projectsData ? array_map(function($p) {
        $statusMap = [
            'active' => ['badge' => __('frontend.customer.project_status.active'), 'class' => 'active'],
            'in_progress' => ['badge' => __('frontend.customer.project_status.active'), 'class' => 'active'],
            'completed' => ['badge' => __('frontend.customer.project_status.completed'), 'class' => 'completed'],
        ];
        $s = $statusMap[$p->status] ?? ['badge' => __('frontend.customer.project_status.active'), 'class' => 'active'];
        $ref = 'PRJ-' . str_pad($p->id, 4, '0', STR_PAD_LEFT);
        return [
            'id' => $p->id,
            'ref' => $ref,
            'title' => $p->name,
            'location' => $p->location ?? 'N/A',
            'status' => $p->status,
            'badge' => $s['badge'],
            'badgeClass' => $s['class'],
            'progress' => $p->progress ?? 0,
            'img' => $p->image,
        ];
    }, $projectsData) : [];
@endphp

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.projects.title') }}</h2>
    <p>{{ __('frontend.customer.projects.subtitle') }}</p>
</div>

<div class="summary-row">
    <div class="summary-card"><i class="fa-solid fa-hard-hat sc-icon"></i><div class="sc-label">{{ __('frontend.customer.projects.total') }}</div><div class="sc-value">{{ str_pad($totalOverall, 2, '0', STR_PAD_LEFT) }}</div></div>
    <div class="summary-card"><i class="fa-solid fa-clock sc-icon" style="color:#cce5ff;"></i><div class="sc-label">{{ __('frontend.customer.projects.active') }}</div><div class="sc-value">{{ str_pad($activeCount, 2, '0', STR_PAD_LEFT) }}</div></div>
    <div class="summary-card"><i class="fa-solid fa-circle-check sc-icon" style="color:#d4edda;"></i><div class="sc-label">{{ __('frontend.customer.projects.completed') }}</div><div class="sc-value">{{ str_pad($completedCount, 2, '0', STR_PAD_LEFT) }}</div></div>
</div>

<div class="controls-bar">
    <div class="filter-group">
        <span class="fil-btn active" data-filter="all" onclick="setFilter(this,'all')">{{ __('frontend.customer.projects.all') }}</span>
        <span class="fil-btn" data-filter="active" onclick="setFilter(this,'active')">{{ __('frontend.customer.projects.active') }}</span>
        <span class="fil-btn" data-filter="completed" onclick="setFilter(this,'completed')">{{ __('frontend.customer.projects.completed') }}</span>
    </div>
</div>

<div id="projectsContainer" class="row g-4"></div>

@if($projects->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $projects->links() }}
</div>
@endif

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>
@endsection

@push('scripts')
<script>
    const projects = @json($projectsJson);

    let currentFilter = 'all';

    function renderProjects(data) {
        const container = document.getElementById('projectsContainer');
        if (!data.length) {
            container.innerHTML = `<div class="col-12 text-center py-5" style="color:#94a3b8;"><i class="fa-solid fa-hard-hat" style="font-size:48px;margin-bottom:16px;display:block;"></i><h5 style="color:var(--primary-blue);">{{ __('frontend.customer.projects.no_projects') }}</h5></div>`;
            return;
        }
        container.innerHTML = data.map(p => {
            const detailUrl = '{{ route('customer.project-detail', ['id' => '__ID__']) }}'.replace('__ID__', p.id);
            return `
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="project-card" onclick="location.href='${detailUrl}'">
                        <div class="pc-img">
                            ${p.img ? `<img src="${p.img}" alt="${p.title}" />` : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:40px;"><i class="fa-solid fa-hard-hat"></i></div>`}
                            <span class="pc-badge ${p.badgeClass}">${p.badge}</span>
                        </div>
                        <div class="pc-body">
                            <div class="pc-ref">${p.ref}</div>
                            <h5>${p.title}</h5>
                            <div class="pc-location"><i class="fa-solid fa-location-dot"></i> ${p.location}</div>
                            <div class="pc-footer">
                                <span class="pc-badge" style="padding:4px 12px;font-size:11px;">${p.badge}</span>
                                <a class="pc-view" onclick="event.stopPropagation();location.href='${detailUrl}'">{{ __('frontend.customer.projects.view_details') }} <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function setFilter(el, f) {
        document.querySelectorAll('.fil-btn').forEach(b => b.classList.remove('active'));
        el.classList.add('active'); currentFilter = f;
        let filtered = currentFilter === 'all' ? projects : projects.filter(p => {
            if (f === 'active') return ['active', 'in_progress'].includes(p.status);
            return p.status === f;
        });
        renderProjects(filtered);
    }

    renderProjects(projects);
</script>
@endpush
