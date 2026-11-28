@extends('layouts.technician')

@section('title', $project->name)

@push('styles')
<style>
  :root { --t-primary: #0f172a; --t-accent: #0891b2; --t-accent-hover: #0e7490; --t-success: #10b981; --t-warning: #f59e0b; --t-danger: #ef4444; --t-blue: #3b82f6; }
  * { box-sizing: border-box; margin: 0; padding: 0; }

  .top-row { display: flex; gap: 24px; margin-bottom: 24px; }
  .top-row > * { flex: 1; min-width: 0; }
  .card-white { background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
  .card-white h3 { font-size: 16px; font-weight: 600; color: var(--t-primary); margin-bottom: 16px; }
  .card-white h4 { font-size: 14px; font-weight: 600; color: var(--t-primary); margin-bottom: 8px; }

  .project-title { font-size: 22px; font-weight: 700; color: var(--t-primary); margin-bottom: 4px; }
  .project-client { color: #64748b; font-size: 14px; margin-bottom: 4px; }
  .project-client i { width: 18px; color: var(--t-accent); }
  .project-location { color: #64748b; font-size: 13px; margin-bottom: 16px; }
  .project-location i { width: 18px; color: var(--t-accent); }

  .status-badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .status-badge.in-progress { background: rgba(8,145,178,.12); color: var(--t-accent); }
  .status-badge.completed { background: rgba(16,185,129,.12); color: var(--t-success); }
  .status-badge.on-hold { background: rgba(245,158,11,.12); color: var(--t-warning); }
  .status-badge.scheduled { background: rgba(59,130,246,.12); color: var(--t-blue); }
  .status-badge.pending { background: rgba(100,116,139,.12); color: #64748b; }
  .status-badge.cancelled { background: rgba(239,68,68,.12); color: var(--t-danger); }

  .priority-badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
  .priority-badge.high { background: rgba(239,68,68,.12); color: var(--t-danger); }
  .priority-badge.medium { background: rgba(245,158,11,.12); color: var(--t-warning); }
  .priority-badge.low { background: rgba(16,185,129,.12); color: var(--t-success); }

  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px; }
  .info-item label { display: block; font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; margin-bottom: 2px; }
  .info-item span { font-size: 13px; font-weight: 500; color: var(--t-primary); }

  .progress-circle { width: 120px; height: 120px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative; }
  .progress-circle-inner { width: 90px; height: 90px; border-radius: 50%; background: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; }
  .progress-circle-inner .pct-num { font-size: 28px; font-weight: 700; color: var(--t-primary); line-height: 1; }
  .progress-circle-inner .pct-label { font-size: 11px; color: #94a3b8; }

  .progress-section { text-align: center; }
  .progress-bar-wrap { height: 8px; background: #e2e8f0; border-radius: 10px; overflow: hidden; margin: 16px 0; }
  .progress-bar-fill { height: 100%; border-radius: 10px; background: var(--t-accent); transition: width .5s ease; }
  .quick-btns { display: flex; gap: 8px; justify-content: center; margin-bottom: 12px; flex-wrap: wrap; }
  .quick-btn { padding: 8px 18px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: var(--t-primary); font-size: 12px; font-weight: 500; cursor: pointer; transition: .2s; }
  .quick-btn:hover { border-color: var(--t-accent); color: var(--t-accent); background: var(--t-accent-light); }
  .btn-complete { padding: 10px 24px; border-radius: 8px; border: none; background: var(--t-success); color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; transition: .2s; }
  .btn-complete:hover { background: #059669; }
  .btn-complete:disabled { opacity: .5; cursor: not-allowed; }

  .middle-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px; }

  .checklist-item { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
  .checklist-item:last-child { border-bottom: none; }
  .checklist-item label { flex: 1; font-size: 13px; color: var(--t-primary); cursor: pointer; }
  .checklist-item input[type="checkbox"] { appearance: none; -webkit-appearance: none; width: 18px; height: 18px; border: 2px solid #cbd5e1; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: .2s; }
  .checklist-item input[type="checkbox"]:checked { background: var(--t-accent); border-color: var(--t-accent); }
  .checklist-item input[type="checkbox"]:checked::after { content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: #fff; font-size: 10px; }
  .checklist-item.done label { text-decoration: line-through; color: #94a3b8; }
  .btn-add-task { margin-top: 12px; padding: 8px 16px; border-radius: 8px; border: 1px dashed #cbd5e1; background: transparent; color: #64748b; font-size: 12px; font-weight: 500; cursor: pointer; width: 100%; transition: .2s; }
  .btn-add-task:hover { border-color: var(--t-accent); color: var(--t-accent); }

  .notes-textarea { width: 100%; min-height: 80px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; font-family: 'Poppins', sans-serif; font-size: 13px; resize: vertical; outline: none; transition: .2s; }
  .notes-textarea:focus { border-color: var(--t-accent); box-shadow: 0 0 0 3px rgba(8,145,178,.1); }
  .btn-save-note { margin-top: 8px; padding: 8px 20px; border-radius: 8px; border: none; background: var(--t-accent); color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; transition: .2s; }
  .btn-save-note:hover { background: var(--t-accent-hover); }

  .timeline { margin-top: 16px; }
  .timeline-item { position: relative; padding-left: 20px; padding-bottom: 14px; border-left: 2px solid #e2e8f0; }
  .timeline-item:last-child { padding-bottom: 0; }
  .timeline-item::before { content: ''; position: absolute; left: -5px; top: 4px; width: 8px; height: 8px; border-radius: 50%; background: var(--t-accent); }
  .timeline-item .tl-time { font-size: 11px; color: #94a3b8; }
  .timeline-item .tl-text { font-size: 12px; color: var(--t-primary); margin-top: 2px; }

  .photo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
  .photo-placeholder { aspect-ratio: 4/3; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: rgba(255,255,255,.7); overflow: hidden; }
  .photo-placeholder img { width: 100%; height: 100%; object-fit: cover; }
  .btn-upload { margin-top: 12px; padding: 8px 20px; border-radius: 8px; border: none; background: var(--t-accent); color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; transition: .2s; }
  .btn-upload:hover { background: var(--t-accent-hover); }
  .btn-upload i { margin-right: 6px; }

  .ms-steps { display: flex; align-items: flex-start; justify-content: space-between; position: relative; padding: 10px 0; }
  .ms-steps::before { content: ''; position: absolute; top: 26px; left: 40px; right: 40px; height: 3px; background: #e2e8f0; z-index: 0; }
  .ms-step { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; flex: 1; text-align: center; }
  .ms-step .ms-circle { width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 700; margin-bottom: 8px; transition: .3s; position: relative; }
  .ms-step .ms-circle.done { background: var(--t-success); color: #fff; box-shadow: 0 0 0 4px rgba(16,185,129,.15); }
  .ms-step .ms-circle.active { background: var(--t-accent); color: #fff; box-shadow: 0 0 0 4px rgba(8,145,178,.15); animation: ms-pulse 2s infinite; }
  .ms-step .ms-circle.pending { background: #f1f5f9; color: #94a3b8; border: 2px dashed #cbd5e1; }
  @keyframes ms-pulse { 0%,100% { box-shadow: 0 0 0 4px rgba(8,145,178,.15); } 50% { box-shadow: 0 0 0 10px rgba(8,145,178,.05); } }
  .ms-step .ms-label { font-size: 12px; font-weight: 600; color: var(--t-primary); margin-bottom: 2px; }
  .ms-step .ms-label.done-label { color: var(--t-success); }
  .ms-step .ms-label.active-label { color: var(--t-accent); }
  .ms-step .ms-date-sm { font-size: 10px; color: #94a3b8; }

  .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--t-accent); text-decoration: none; margin-bottom: 16px; font-weight: 500; }
  .back-link:hover { color: var(--t-accent-hover); }

  /* NEW: description / specs / features */
  .desc-text { font-size: 13px; line-height: 1.7; color: #475569; }
  .kv-list { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
  .kv-item { display: flex; justify-content: space-between; gap: 12px; padding: 10px 14px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 10px; font-size: 12.5px; }
  .kv-item .k { color: #64748b; }
  .kv-item .v { color: var(--t-primary); font-weight: 600; text-align: right; }
  .feat-list { list-style: none; margin-top: 12px; }
  .feat-list li { display: flex; align-items: flex-start; gap: 8px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: var(--t-primary); }
  .feat-list li:last-child { border-bottom: none; }
  .feat-list li i { color: var(--t-success); margin-top: 2px; }

  /* NEW: data tables (order / quote) */
  .data-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 12.5px; }
  .data-table th { text-align: left; padding: 10px 12px; color: #64748b; font-weight: 600; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .data-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: var(--t-primary); }
  .data-table tr:last-child td { border-bottom: none; }
  .data-table .num { text-align: right; font-variant-numeric: tabular-nums; }
  .data-table .row-total td { font-weight: 700; border-top: 2px solid #e2e8f0; }

  /* NEW: activity log */
  .act-item { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
  .act-item:last-child { border-bottom: none; }
  .act-item .act-ico { width: 34px; height: 34px; min-width: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 13px; color: var(--t-accent); background: rgba(8,145,178,.1); }
  .act-item .act-body { flex: 1; }
  .act-item .act-msg { font-size: 13px; color: var(--t-primary); }
  .act-item .act-msg .act-old { color: var(--t-danger); text-decoration: line-through; }
  .act-item .act-msg .act-new { color: var(--t-success); font-weight: 600; }
  .act-item .act-meta { font-size: 11px; color: #94a3b8; margin-top: 2px; }
  .act-item .act-meta i { margin-right: 4px; }

  /* NEW: grid for overview + description side */
  .detail-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; margin-bottom: 24px; }

  /* Order/quote toggle chips */
  .chip { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 600; }
  .chip.pay-paid { background: rgba(16,185,129,.12); color: var(--t-success); }
  .chip.pay-partial { background: rgba(245,158,11,.12); color: var(--t-warning); }
  .chip.pay-unpaid { background: rgba(239,68,68,.12); color: var(--t-danger); }

  @media (max-width: 1100px) { .middle-grid { grid-template-columns: 1fr 1fr; } .detail-grid { grid-template-columns: 1fr; } }
  @media (max-width: 768px) {
    .top-row { flex-direction: column; }
    .middle-grid { grid-template-columns: 1fr; }
    .ms-steps { flex-direction: column; gap: 16px; padding: 0; }
    .ms-steps::before { display: none; }
    .ms-step { flex-direction: row; gap: 14px; text-align: left; }
    .ms-step .ms-circle { margin-bottom: 0; flex-shrink: 0; }
    .kv-list { grid-template-columns: 1fr; }
  }
  @media (max-width: 480px) { .info-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@php
    $statusClass = match($project->status) {
        'completed' => 'completed',
        'on_hold' => 'on-hold',
        'scheduled' => 'scheduled',
        'pending' => 'pending',
        'cancelled' => 'cancelled',
        default => 'in-progress'
    };
    $priorityClass = match($project->priority ?? 'medium') {
        'high' => 'high',
        'low' => 'low',
        default => 'medium'
    };
    $customer = $project->customer;
    $order = $project->order;
    $quote = $project->quote ?? $order?->quote;
    $currency = $customer?->currency ?? ($quote?->currency ?? 'EUR');

    $rawNotes = $project->getRawOriginal('notes');
    $notesList = is_string($rawNotes) && $rawNotes !== '' ? (json_decode($rawNotes, true) ?: []) : ($rawNotes ?? []);
    $tasks = $project->tasks ?? $project->checklist ?? [];

    $milestones = $project->milestones ?? collect([]);
    $stages = $project->stages->sortBy('sort_order');
    $activities = $project->activities->sortByDesc('happened_at');

    $payClass = match($order?->payment_status) {
        'paid' => 'pay-paid',
        'partial' => 'pay-partial',
        default => 'pay-unpaid'
    };
@endphp

@section('content')
<div class="main-content">
    <div class="page-header">
        <a href="{{ route('technician.projects') }}" class="back-link"><i class="fas fa-arrow-left"></i> {{ __('frontend.technician.project_detail.back_to_projects') }}</a>
        <h2>{{ __('frontend.technician.project_detail.project_overview') }}</h2>
        <p>{{ __('frontend.technician.project_detail.overview_subtitle') }}</p>
    </div>

    <div class="top-row">
        <div class="card-white">
            <img src="{{ $project->cover_image ?: ($project->image ?: asset('front/images/hero.jfif')) }}" alt="{{ $project->name }}" style="width:100%;height:140px;object-fit:cover;border-radius:10px;margin-bottom:12px;">
            <div class="project-title">{{ $project->name }}</div>
            <div class="project-client">
                <i class="fas fa-user"></i> {{ $customer?->contact_name ?? $customer?->company_name ?? 'N/A' }}
                @if ($customer?->company_name && $customer?->company_name !== $customer?->contact_name)
                    <span style="color:#94a3b8;"> · {{ $customer->company_name }}</span>
                @endif
            </div>
            @if ($customer?->phone)
            <div class="project-client"><i class="fas fa-phone"></i> {{ $customer->phone }}</div>
            @endif
            @if ($customer?->email)
            <div class="project-client"><i class="fas fa-envelope"></i> {{ $customer->email }}</div>
            @endif
            <div class="project-location"><i class="fas fa-location-dot"></i> {{ $project->location ?? $customer?->address ?? 'N/A' }}</div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
                <span class="status-badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $project->status ?? 'in_progress')) }}</span>
                @if($project->priority ?? false)
                <span class="priority-badge {{ $priorityClass }}">{{ ucfirst($project->priority) }} Priority</span>
                @endif
                @if($order && $order->payment_status)
                <span class="chip {{ $payClass }}"><i class="fas fa-money-bill-wave"></i> {{ ucfirst(str_replace('_',' ',$order->payment_status)) }}</span>
                @endif
            </div>
            <div class="info-grid">
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.started') }}</label><span>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : 'N/A' }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.expected_completion') }}</label><span>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'N/A' }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.days_remaining') }}</label><span>{{ $project->days_left !== null ? $project->days_left.' '.__('frontend.technician.projects.days_left') : ($project->status === 'completed' ? __('frontend.technician.projects.done') : 'N/A') }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.progress') }}</label><span>{{ $project->progress ?? 0 }}%</span></div>
                @if($project->assignedTo)
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.assigned_to') }}</label><span>{{ $project->assignedTo->name }}</span></div>
                @endif
                @if($order)
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_number') }}</label><span>{{ $order->order_number }}</span></div>
                @endif
            </div>
        </div>
        <div class="card-white progress-section">
            <h3>{{ __('frontend.technician.project_detail.progress') }}</h3>
            <div class="progress-circle" style="background: conic-gradient(var(--t-accent) {{ $project->progress ?? 0 }}%, #e2e8f0 {{ $project->progress ?? 0 }}%);">
                <div class="progress-circle-inner">
                    <span class="pct-num" id="pctNum">{{ $project->progress ?? 0 }}</span>
                    <span class="pct-label">%</span>
                </div>
            </div>
            <div class="progress-bar-wrap">
                <div class="progress-bar-fill" id="progressFill" style="width:{{ $project->progress ?? 0 }}%;"></div>
            </div>
            <div class="quick-btns">
                <button class="quick-btn" onclick="updateProgress(5)">+5%</button>
                <button class="quick-btn" onclick="updateProgress(10)">+10%</button>
                <button class="quick-btn" onclick="updateProgress(25)">+25%</button>
            </div>
            <button class="btn-complete" id="btnComplete" onclick="markComplete()" {{ ($project->progress ?? 0) >= 100 ? 'disabled' : '' }}>
                <i class="fas fa-check-circle"></i> {{ __('frontend.technician.project_detail.mark_complete') }}
            </button>
        </div>
    </div>

    @if($project->description || count($project->technical_specs ?? []) || count($project->features ?? []))
    <div class="card-white" style="margin-bottom:24px;">
        <h3><i class="fas fa-circle-info" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.project_details') }}</h3>
        @if($project->description)
        <p class="desc-text">{{ $project->description }}</p>
        @endif
        @if(count($project->technical_specs ?? []))
        <h4 style="margin-top:16px;"><i class="fas fa-sliders" style="color:var(--t-accent);margin-right:6px;"></i> {{ __('frontend.technician.project_detail.technical_specs') }}</h4>
        <div class="kv-list">
            @foreach($project->technical_specs as $specKey => $specValue)
            <div class="kv-item"><span class="k">{{ is_string($specKey) ? $specKey : '—' }}</span><span class="v">{{ $specValue }}</span></div>
            @endforeach
        </div>
        @endif
        @if(count($project->features ?? []))
        <h4 style="margin-top:16px;"><i class="fas fa-star" style="color:var(--t-warning);margin-right:6px;"></i> {{ __('frontend.technician.project_detail.features') }}</h4>
        <ul class="feat-list">
            @foreach($project->features as $feature)
            <li><i class="fas fa-check-circle"></i> {{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}</li>
            @endforeach
        </ul>
        @endif
    </div>
    @endif

    <div class="middle-grid">
        <div class="card-white">
            <h3><i class="fas fa-list-check" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.tasks_section') }}</h3>
            <div id="checklist">
                @forelse($tasks as $task)
                <div class="checklist-item {{ $task['done'] ?? $task['completed'] ?? false ? 'done' : '' }}">
                    <input type="checkbox" {{ $task['done'] ?? $task['completed'] ?? false ? 'checked' : '' }} onchange="toggleTask({{ $loop->index }}, this)">
                    <label>{{ $task['text'] ?? $task['name'] ?? $task->description ?? 'Task' }}</label>
                </div>
                @empty
                <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">{{ __('frontend.technician.project_detail.no_tasks') }}</p>
                @endforelse
            </div>
            <button class="btn-add-task" onclick="addTask()"><i class="fas fa-plus"></i> {{ __('frontend.technician.project_detail.add_task') }}</button>
        </div>
        <div class="card-white">
            <h3><i class="fas fa-pen" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.site_notes') }}</h3>
            <textarea class="notes-textarea" id="siteNote" placeholder="{{ __('frontend.technician.project_detail.note_placeholder') }}"></textarea>
            <button class="btn-save-note" onclick="saveNote()"><i class="fas fa-save"></i> {{ __('frontend.technician.project_detail.save_note') }}</button>
            <div class="timeline" id="notesTimeline">
                @forelse($notesList as $note)
                <div class="timeline-item">
                    <div class="tl-time">{{ $note['created_at'] ?? $note['date'] ?? '' }}</div>
                    <div class="tl-text">{{ $note['text'] ?? $note['message'] ?? $note['content'] ?? '' }}</div>
                </div>
                @empty
                <p style="color:#94a3b8;font-size:13px;text-align:center;padding:10px 0;">{{ __('frontend.technician.project_detail.no_notes') }}</p>
                @endforelse
            </div>
        </div>
        <div class="card-white">
            <h3><i class="fas fa-camera" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.site_photos') }}</h3>
            <div class="photo-grid" id="photoGrid">
                @php
                    $photos = $project->getMedia('project_photos');
                    $galleryPhotos = $project->galleryItems
                        ->map(fn ($g) => $g->getFirstMediaUrl('gallery_images'))
                        ->filter(fn ($u) => $u);
                @endphp
                @forelse($photos as $photo)
                <div class="photo-placeholder" style="background:linear-gradient(135deg,#0891b2,#0e7490);">
                    <img src="{{ $photo->getUrl() }}" alt="Site photo">
                </div>
                @empty
                    @forelse($galleryPhotos as $gUrl)
                    <div class="photo-placeholder" style="background:linear-gradient(135deg,#0891b2,#0e7490);">
                        <img src="{{ $gUrl }}" alt="Site photo">
                    </div>
                    @empty
                    <div class="photo-placeholder" style="background:linear-gradient(135deg,#0891b2,#0e7490);grid-column:1/-1;"><i class="fas fa-camera"></i></div>
                    @endforelse
                @endforelse
            </div>
            <input type="file" id="sitePhotoInput" accept="image/*" style="display:none" onchange="uploadSitePhoto(this)">
            <button class="btn-upload" onclick="document.getElementById('sitePhotoInput').click()"><i class="fas fa-upload"></i> {{ __('frontend.technician.project_detail.upload_photos') }}</button>
        </div>
    </div>

    @if($milestones->count() > 0)
    <section class="section-block" style="margin-bottom:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-road" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.timeline') }}</h3>
        <div class="card-white" style="padding:20px;">
            @php
                $foundActive = false;
            @endphp
            <div class="ms-steps">
                @foreach($milestones as $milestone)
                @php
                    $done = $milestone->status === 'completed' || !empty($milestone->completed_date);
                    $isActive = false;
                    if (!$milestone->status && $milestone->completed_date) $done = true;
                    if (!$done && !$foundActive) {
                        $isActive = true;
                        $foundActive = true;
                    }
                    $cls = $done ? 'done' : ($isActive ? 'active' : 'pending');
                    $lblCls = $done ? 'done-label' : ($isActive ? 'active-label' : '');
                    $dueDate = $milestone->due_date ? \Carbon\Carbon::parse($milestone->due_date)->format('M d, Y') : ($milestone->scheduled_date ? \Carbon\Carbon::parse($milestone->scheduled_date)->format('M d, Y') : 'TBD');
                    $dateText = $milestone->completed_date ? \Carbon\Carbon::parse($milestone->completed_date)->format('M d, Y') : $dueDate;
                @endphp
                <div class="ms-step">
                    <div class="ms-circle {{ $cls }}">{!! $done ? '&#10003;' : '&#9679;' !!}</div>
                    <div>
                        <div class="ms-label {{ $lblCls }}">{{ $milestone->title }}</div>
                        <div class="ms-date-sm">{{ $milestone->description }}</div>
                        <div class="ms-date-sm"><i class="fas fa-calendar me-1"></i> {{ $dateText }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="section-block" style="margin-bottom:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-layer-group" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.stages_section') }}</h3>
        <div class="card-white" style="padding:20px;">
            @forelse($stages as $stage)
            @php
                $stCls = $stage->status === 'completed' ? 'done' : ($stage->status === 'in_progress' ? 'active' : 'pending');
                $stIcon = $stage->status === 'completed' ? '&#10003;' : '&#9679;';
                $stDate = $stage->completed_at?->format('M d, Y') ?? ($stage->started_at?->format('M d, Y') ?? 'TBD');
            @endphp
            <div style="display:flex;gap:14px;padding:12px 0;border-bottom:1px solid #f1f5f9;align-items:center;">
                <div class="ms-circle {{ $stCls }}" style="width:40px;height:40px;min-width:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;{{ $stage->status === 'completed' ? 'background:var(--t-success);color:#fff;' : ($stage->status === 'in_progress' ? 'background:var(--t-accent);color:#fff;' : 'background:#f1f5f9;color:#94a3b8;border:2px dashed #cbd5e1;') }}">{!! $stIcon !!}</div>
                <div style="flex:1;">
                    <div style="font-size:13px;font-weight:600;color:var(--t-primary);">{{ $stage->label }}</div>
                    @if($stage->description)<div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $stage->description }}</div>@endif
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px;"><i class="fas fa-calendar me-1"></i> {{ $stDate }}</div>
                </div>
                <span style="padding:3px 12px;border-radius:20px;font-size:10px;font-weight:600;{{ $stage->status === 'completed' ? 'background:rgba(16,185,129,.12);color:var(--t-success);' : ($stage->status === 'in_progress' ? 'background:rgba(8,145,178,.12);color:var(--t-accent);' : 'background:#f1f5f9;color:#94a3b8;') }}">{{ ucfirst(str_replace('_', ' ', $stage->status ?? 'pending')) }}</span>
            </div>
            @empty
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">{{ __('frontend.technician.project_detail.no_stages') }}</p>
            @endforelse
        </div>
    </section>

    @php
        $hasOrder = (bool) $project->order;
        $hasQuote = (bool) ($quote ?? null) && ($quote?->items->count() ?? 0) > 0;
    @endphp
    @if($hasOrder)
    <section class="section-block" style="margin-bottom:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-box" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.order_section') }}</h3>
        <div class="card-white" style="padding:20px;">
            <div class="middle-grid" style="margin-bottom:16px;">
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_number') }}</label><span>{{ $order->order_number }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_status') }}</label><span style="text-transform:capitalize;">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_date') }}</label><span>{{ $order->created_at?->format('M d, Y') ?? 'N/A' }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_paid') }}</label><span>{{ number_format((float) $order->paid_amount, 2) }} {{ $currency }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_due') }}</label><span>{{ number_format(max(0, (float) $order->total - (float) $order->paid_amount), 2) }} {{ $currency }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.order_items') }}</label><span>{{ $order->items->count() }}</span></div>
            </div>
            @if($order->items->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('frontend.technician.project_detail.item_product') }}</th>
                        <th style="width:80px;">{{ __('frontend.technician.project_detail.item_qty') }}</th>
                        <th class="num" style="width:130px;">{{ __('frontend.technician.project_detail.item_price') }}</th>
                        <th class="num" style="width:140px;">{{ __('frontend.technician.project_detail.item_subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}@if($item->sku) <span style="color:#94a3b8;font-size:11px;">({{ $item->sku }})</span>@endif</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="num">{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="num">{{ number_format((float) $item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align:right;color:#64748b;">{{ __('frontend.technician.project_detail.item_subtotal') }}</td>
                        <td class="num">{{ number_format((float) $order->subtotal, 2) }}</td>
                    </tr>
                    @if((float) $order->discount > 0)
                    <tr>
                        <td colspan="3" style="text-align:right;color:#64748b;">{{ __('frontend.technician.project_detail.discount') }}</td>
                        <td class="num">-{{ number_format((float) $order->discount, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="row-total">
                        <td colspan="3" style="text-align:right;">{{ __('frontend.technician.project_detail.order_total') }}</td>
                        <td class="num">{{ number_format((float) $order->total, 2) }} {{ $currency }}</td>
                    </tr>
                </tbody>
            </table>
            @endif
        </div>
    </section>
    @endif

    @if($hasQuote)
    <section class="section-block" style="margin-bottom:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-file-invoice" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.quote_section') }}</h3>
        <div class="card-white" style="padding:20px;">
            <div class="middle-grid" style="margin-bottom:16px;">
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.quote_number') }}</label><span>{{ $quote->quote_number }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.quote_status') }}</label><span style="text-transform:capitalize;">{{ ucwords(str_replace('_', ' ', $quote->status)) }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.quote_valid') }}</label><span>{{ $quote->valid_until?->format('M d, Y') ?? 'N/A' }}</span></div>
                <div class="info-item"><label>{{ __('frontend.technician.project_detail.quote_total') }}</label><span>{{ number_format((float) $quote->total, 2) }} {{ $quote->currency ?? 'EUR' }}</span></div>
            </div>
            @if($quote->items->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('frontend.technician.project_detail.item_product') }}</th>
                        <th style="width:80px;">{{ __('frontend.technician.project_detail.item_qty') }}</th>
                        <th class="num" style="width:130px;">{{ __('frontend.technician.project_detail.item_price') }}</th>
                        <th class="num" style="width:140px;">{{ __('frontend.technician.project_detail.item_subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quote->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}@if($item->sku) <span style="color:#94a3b8;font-size:11px;">({{ $item->sku }})</span>@endif</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="num">{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="num">{{ number_format((float) $item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="row-total">
                        <td colspan="3" style="text-align:right;">{{ __('frontend.technician.project_detail.quote_total') }}</td>
                        <td class="num">{{ number_format((float) $quote->total, 2) }} {{ $quote->currency ?? 'EUR' }}</td>
                    </tr>
                </tbody>
            </table>
            @endif
        </div>
    </section>
    @endif

    @if($order)
    <section class="section-block" style="margin-bottom:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-calendar-check" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.appointments_section') }}</h3>
        <div class="card-white" style="padding:20px;">
            @forelse($order->appointments as $appt)
            @php
                $apStatus = $appt->status === 'completed' ? 'completed' : ($appt->status === 'cancelled' ? 'cancelled' : ($appt->status === 'pending' ? 'pending' : 'in-progress'));
                $apTypeLabels = [
                    'survey' => __('frontend.technician.appointments.type_survey'),
                    'installation' => __('frontend.technician.appointments.type_installation'),
                    'inspection' => __('frontend.technician.appointments.type_inspection'),
                    'maintenance' => __('frontend.technician.appointments.type_maintenance'),
                    'measurement' => 'Measurement',
                    'service' => 'Service',
                ];
                $apTypeLabel = $apTypeLabels[$appt->type] ?? ucfirst(str_replace('_', ' ', $appt->type ?? 'Appointment'));
            @endphp
            <div style="display:flex;gap:14px;padding:12px 0;border-bottom:1px solid #f1f5f9;align-items:flex-start;">
                <div style="width:42px;height:42px;min-width:42px;border-radius:12px;background:rgba(8,145,178,.1);display:flex;align-items:center;justify-content:center;color:var(--t-accent);font-size:16px;"><i class="fas {{ $appt->type === 'installation' ? 'fa-truck-fast' : 'fa-ruler-combined' }}"></i></div>
                <div style="flex:1;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span style="font-size:13px;font-weight:600;color:var(--t-primary);text-transform:capitalize;">{{ $apTypeLabel }}</span>
                        <span class="status-badge {{ $apStatus }}">{{ ucfirst($appt->status) }}</span>
                    </div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px;"><i class="fas fa-calendar me-1"></i> {{ $appt->scheduled_at?->format('M d, Y · H:i') ?? 'N/A' }}</div>
                    @if($appt->location)<div style="font-size:12px;color:#94a3b8;margin-top:2px;"><i class="fas fa-location-dot me-1"></i> {{ $appt->location }}</div>@endif
                    @if(($appt->notes ?? '') !== '')<div style="font-size:12px;color:#64748b;margin-top:4px;background:#f8fafc;border:1px solid #f1f5f9;border-radius:8px;padding:6px 10px;line-height:1.5;"><i class="fas fa-note-sticky me-1" style="color:var(--t-accent);"></i> {{ $appt->notes }}</div>@endif
                    @if(($appt->customer_message ?? '') !== '')<div style="font-size:12px;color:var(--t-warning);margin-top:4px;background:#fff7ed;border:1px solid #ffedd5;border-radius:8px;padding:6px 10px;line-height:1.5;"><i class="fas fa-envelope-circle-check me-1"></i> <strong>{{ __('frontend.technician.project_detail.appointment_team_message') }}:</strong> {{ $appt->customer_message }}</div>@endif
                </div>
            </div>
            @empty
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">{{ __('frontend.technician.project_detail.no_appointments') }}</p>
            @endforelse
        </div>
    </section>
    @endif

    @if($activities->count())
    <section class="section-block" style="margin-top:20px;">
        <h3 class="section-title" style="font-size:16px;font-weight:600;color:var(--t-primary);margin-bottom:20px;"><i class="fas fa-clock-rotate-left" style="color:var(--t-accent);margin-right:8px;"></i> {{ __('frontend.technician.project_detail.activity_log') }}</h3>
        <div class="card-white" style="padding:20px;">
            @foreach($activities as $activity)
            <div class="act-item">
                <div class="act-ico"><i class="fas fa-circle-info"></i></div>
                <div class="act-body">
                    <div class="act-msg">
                        {{ $activity->label }}
                        @if($activity->old_value || $activity->new_value)
                        <span class="act-old">{{ $activity->old_value }}</span>
                        <i class="fas fa-arrow-right" style="font-size:10px;color:#94a3b8;margin:0 4px;"></i>
                        <span class="act-new">{{ $activity->new_value }}</span>
                        @endif
                    </div>
                    @if($activity->description)<div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $activity->description }}</div>@endif
                    <div class="act-meta"><i class="fas fa-clock"></i>{{ $activity->happened_at?->format('M d, Y · H:i') }} @if($activity->user)<i class="fas fa-user me-1" style="margin-left:10px;"></i>{{ $activity->user->name }}@endif</div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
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
  const project = @json($project);

  let currentProgress = null;

  function updateProgress(amount) {
    const p = project;
    if (currentProgress === null) currentProgress = p.progress ?? 0;
    currentProgress = Math.min(100, currentProgress + amount);
    document.getElementById('pctNum').textContent = currentProgress;
    document.getElementById('progressFill').style.width = currentProgress + '%';
    document.querySelector('.progress-circle').style.background = `conic-gradient(var(--t-accent) ${currentProgress}%, #e2e8f0 ${currentProgress}%)`;
    document.getElementById('btnComplete').disabled = currentProgress < 100;
    fetch('{{ route('technician.projects.progress', ['project' => $project->id]) }}', {
      method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({ progress: currentProgress })
    });
  }

  function markComplete() {
    const val = currentProgress !== null ? currentProgress : (project.progress ?? 0);
    if (val < 100) {
      Swal.fire({ icon: 'warning', title: "{{ __('frontend.technician.project_detail.progress_incomplete') }}", text: "{{ __('frontend.technician.project_detail.progress_must_be_100') }}", background: '#0f172a', color: '#f1f5f9', confirmButtonColor: '#0891b2' });
      return;
    }
    fetch('{{ route('technician.projects.progress', ['project' => $project->id]) }}', {
      method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({ progress: 100, status: 'completed' })
    }).then(r => r.json()).then(d => {
      if (d.success) { Swal.fire({ icon: 'success', title: "{{ __('frontend.technician.project_detail.completed_title') }}", text: d.message || "{{ __('frontend.technician.project_detail.completed_message') }}", background: '#0f172a', color: '#f1f5f9', confirmButtonColor: '#0891b2' }); document.getElementById('btnComplete').disabled = true; }
      else Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: d.message, background: '#0f172a', color: '#f1f5f9', confirmButtonColor: '#0891b2' });
    }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}", background: '#0f172a', color: '#f1f5f9', confirmButtonColor: '#0891b2' }));
  }

  function toggleTask(idx, el) {
    fetch('{{ route('technician.projects.tasks.toggle', ['project' => $project->id]) }}', {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({ index: idx, done: el.checked })
    }).catch(() => {});
    el.closest('.checklist-item').classList.toggle('done', el.checked);
  }

  function addTask() {
    Swal.fire({
      title: "{{ __('frontend.technician.project_detail.add_task') }}",
      input: 'text',
      inputPlaceholder: "{{ __('frontend.technician.project_detail.task_modal.placeholder') }}",
      confirmButtonColor: '#0891b2',
      showCancelButton: true,
      preConfirm: (v) => { if (!v) { Swal.showValidationMessage('Please enter a task'); } return v; }
    }).then(r => {
      if (r.isConfirmed && r.value) {
        fetch('{{ route('technician.projects.tasks.add', ['project' => $project->id]) }}', {
          method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
          body: JSON.stringify({ task: r.value })
        }).then(res => res.json()).then(d => {
          if (d.success) {
            const checklist = document.getElementById('checklist');
            const empty = checklist.querySelector('p');
            if (empty) empty.remove();
            const div = document.createElement('div');
            div.className = 'checklist-item';
            div.innerHTML = `<input type="checkbox" onchange="toggleTask(${checklist.querySelectorAll('.checklist-item').length}, this)"><label>${r.value}</label>`;
            checklist.appendChild(div);
            Swal.fire({ icon: 'success', title: 'Task Added', timer: 1500, showConfirmButton: false });
          }
        }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}" }));
      }
    });
  }

  function saveNote() {
    const text = document.getElementById('siteNote').value.trim();
    if (!text) return;
    fetch('{{ route('technician.projects.notes', ['project' => $project->id]) }}', {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({ note: text })
    }).then(r => r.json()).then(d => {
      if (d.success) {
        const now = new Date();
        const ts = now.toISOString().slice(0,10) + ' ' + now.toTimeString().slice(0,5);
        document.getElementById('siteNote').value = '';
        const timeline = document.getElementById('notesTimeline');
        const item = document.createElement('div');
        item.className = 'timeline-item';
        item.innerHTML = `<div class="tl-time">${ts}</div><div class="tl-text">${text}</div>`;
        const empty = timeline.querySelector('p');
        if (empty) empty.remove();
        timeline.prepend(item);
      } else Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: d.message });
    }).catch(() => Swal.fire({ icon: 'error', title: "{{ __('frontend.common.error') }}", text: "{{ __('frontend.common.network_error') }}" }));
  }

  function uploadSitePhoto(input) {
    if (!input.files || !input.files[0]) return;
    const formData = new FormData();
    formData.append('photo', input.files[0]);
    formData.append('_token', '{{ csrf_token() }}');

    Swal.fire({ title: 'Uploading...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

    fetch('{{ route('technician.projects.photos.upload', ['project' => $project->id]) }}', {
      method: 'POST',
      body: formData
    }).then(r => r.json()).then(d => {
      if (d.success) {
        const grid = document.getElementById('photoGrid');
        const empty = grid.querySelector('.photo-placeholder:only-child');
        if (empty && empty.textContent.trim() === '') empty.remove();
        const div = document.createElement('div');
        div.className = 'photo-placeholder';
        div.innerHTML = `<img src="${d.url}" style="width:100%;height:100%;object-fit:cover;">`;
        grid.prepend(div);
        Swal.fire({ icon: 'success', title: 'Uploaded!', timer: 1500, showConfirmButton: false });
      } else {
        Swal.fire({ icon: 'error', title: 'Upload Failed', text: d.message });
      }
    }).catch(() => Swal.fire({ icon: 'error', title: 'Upload Failed', text: 'Network error.' }));
  }
</script>
@endpush