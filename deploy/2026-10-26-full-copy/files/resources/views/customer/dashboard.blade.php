@extends('layouts.customer')

@section('title', __('frontend.customer.dashboard.title'))

@push('styles')
<style>
    .stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px 26px;
        transition: 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .stat-card:hover { border-color: var(--primary-blue); box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
    .stat-card .sc-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
    .stat-card .sc-top .sc-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
    .stat-card .sc-top .sc-badge { font-size: 11px; font-weight: 600; padding: 4px 14px; border-radius: 50px; }
    .stat-card .sc-number { font-size: 32px; font-weight: 700; color: var(--primary-blue); line-height: 1.2; }
    .stat-card .sc-label { font-size: 13px; color: #64748b; font-weight: 500; }
    .stat-card .sc-footer { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.25s; }
    .stat-card .sc-footer:hover { gap: 4px; }
    .project-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
    }
    .project-card .pc-img { height: 220px; background: #e2e8f0; position: relative; overflow: hidden; }
    .project-card .pc-img img { width: 100%; height: 100%; object-fit: cover; }
    .project-card .pc-img .pc-overlay {
        position: absolute; bottom: 0; left: 0; right: 0;
        padding: 24px;
        background: linear-gradient(to top, rgba(10,25,41,0.92) 0%, transparent 100%);
    }
    .project-card .pc-img .pc-overlay h5 { color: #fff; font-weight: 700; margin: 0; font-size: 18px; }
    .project-card .pc-img .pc-overlay p { color: rgba(255,255,255,0.7); margin: 2px 0 0; font-size: 13px; }
    .project-card .pc-body { padding: 28px; }
    .project-card .pc-body .status-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .project-card .pc-body .status-row .sr-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; font-weight: 600; }
    .project-card .pc-body .status-row .sr-value { font-size: 13px; font-weight: 600; }
    .project-timeline { position: relative; padding-left: 0; }
    .project-timeline::before {
        content: ""; position: absolute; left: 16px; top: 8px; bottom: 8px;
        width: 2px; background: #e2e8f0;
    }
    .tl-item { display: flex; gap: 16px; padding: 12px 0; position: relative; }
    .tl-item .tl-dot {
        width: 34px; height: 34px; min-width: 34px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; z-index: 1; position: relative; color: #fff;
    }
    .tl-item .tl-dot.done { background: var(--primary-blue); }
    .tl-item .tl-dot.active { background: var(--cta-orange); box-shadow: 0 0 0 5px rgba(255,107,0,0.15); }
    .tl-item .tl-dot.pending { background: #e2e8f0; color: #94a3b8; }
    .tl-item .tl-c { flex: 1; padding-top: 2px; }
    .tl-item .tl-c h6 { font-size: 14px; font-weight: 600; color: var(--primary-blue); margin: 0 0 2px; }
    .tl-item .tl-c p { font-size: 12px; color: #64748b; margin: 0; }
    .expert-card {
        background: var(--primary-blue);
        border-radius: 18px;
        padding: 32px 28px;
        color: #fff;
    }
    .expert-card h6 { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-bottom: 20px; opacity: 0.7; }
    .expert-card .expert-info { display: flex; gap: 16px; align-items: center; margin-bottom: 20px; }
    .expert-card .expert-info .e-avatar { width: 56px; height: 56px; border-radius: 50%; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .expert-card .expert-info h5 { font-weight: 700; margin: 0; font-size: 18px; }
    .expert-card .expert-info p { margin: 0; font-size: 13px; opacity: 0.7; }
    .expert-card .btn-row { display: flex; gap: 12px; }
    .expert-card .btn-row .btn-exp { flex: 1; padding: 12px; border-radius: 12px; font-weight: 600; font-size: 13px; border: none; transition: 0.3s; }
    .expert-card .btn-row .btn-exp.primary { background: #fff; color: var(--primary-blue); }
    .expert-card .btn-row .btn-exp.primary:hover { background: var(--cta-orange); color: #fff; }
    .expert-card .btn-row .btn-exp.outline { background: transparent; border: 1px solid rgba(255,255,255,0.3); color: #fff; }
    .expert-card .btn-row .btn-exp.outline:hover { background: rgba(255,255,255,0.1); }
    .docs-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px;
    }
    .docs-card .dc-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .docs-card .dc-header h6 { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; color: var(--primary-blue); margin: 0; }
    .docs-card .dc-header a { font-size: 12px; font-weight: 600; color: var(--primary-blue); text-decoration: none; cursor: pointer; }
    .docs-card .dc-header a:hover { text-decoration: underline; }
    .doc-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 12px; border: 1px solid #f8fafc; transition: 0.2s; cursor: pointer; }
    .doc-item:hover { border-color: #e2e8f0; }
    .doc-item .di-left { display: flex; align-items: center; gap: 14px; }
    .doc-item .di-left i { font-size: 22px; }
    .doc-item .di-left .di-info p { margin: 0; font-size: 13px; font-weight: 600; color: var(--primary-blue); }
    .doc-item .di-left .di-info span { font-size: 11px; color: #94a3b8; }
    .doc-item .di-dl { color: #94a3b8; transition: 0.2s; cursor: pointer; }
    .doc-item .di-dl:hover { color: var(--primary-blue); }
    @media (max-width: 576px) {
        .stat-card { padding: 22px 20px; }
        .stat-card .sc-number { font-size: 26px; }
        .project-card .pc-body { padding: 20px; }
        .expert-card { padding: 24px 20px; }
    }
    .toast-container { z-index: 9999; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h2>{{ __('frontend.customer.welcome', ['name' => $customer->contact_name]) }}</h2>
    <p>{{ __('frontend.customer.dashboard.welcome_subtitle') }}</p>
</div>

@php
    $activeProjects = $projects->whereIn('status', ['active', 'in_progress', 'pending']);
    $pendingQuotes = $quotes->where('status', 'sent');
    $nextAppointment = $appointments->where('status', 'scheduled')->sortBy('scheduled_at')->first();
    $featuredProject = $projects->first();
    $latestQuote = $quotes->first();
@endphp

@if($latestQuote)
    @php
        $quoteStatusClass = match ($latestQuote->status) {
            'active', 'sent', 'viewed' => 'bg-emerald-500/20 text-emerald-300',
            'pending' => 'bg-amber-500/20 text-amber-300',
            'under_review', 'in_execution' => 'bg-primary-500/20 text-primary-300',
            'rejected' => 'bg-rose-500/20 text-rose-300',
            'completed' => 'bg-blue-500/20 text-blue-300',
            default => 'bg-white/20 text-white',
        };
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="stat-card p-4"
                 style="background: linear-gradient(135deg, var(--primary-blue) 0%, #15304a 100%); color: #fff;">

                <div class="row align-items-center g-3">

                    <div class="col-12 col-md-8">

                        <div class="d-flex flex-wrap align-items-center gap-3 mb-2">

                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold bg-white/20 text-white ring-1 ring-white/30">
                                <i class="fa-solid fa-file-lines"></i>
                                {{ $latestQuote->quote_number }}
                            </span>

                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $quoteStatusClass }} ring-1 ring-current/30">
                                {{ \App\Models\Quote::statusLabel($latestQuote->status) }}
                            </span>

                        </div>

                        @if(
                            $latestQuote->configurator_data &&
                            (
                                ($latestQuote->configurator_data['width'] ?? null) ||
                                ($latestQuote->configurator_data['depth'] ?? null)
                            )
                        )
                            <div class="text-sm opacity-80">
                                {{ $latestQuote->configurator_data['width'] ?? '?' }}m
                                ×
                                {{ $latestQuote->configurator_data['depth'] ?? '?' }}m
                                =
                                {{ $latestQuote->configurator_data['area'] ?? '?' }} m²
                            </div>
                        @endif

                        <div class="mt-2 text-lg font-bold text-white">
                            <span class="opacity-70">€</span>{{ number_format($latestQuote->total, 2) }}
                            {{ $latestQuote->currency ?? 'EUR' }}
                        </div>

                        <div class="mt-1 text-xs opacity-60">
                            {{ __('frontend.customer.dashboard.quote_issued') }}
                            {{ $latestQuote->created_at->format('d M Y') }}

                            @if($latestQuote->valid_until)
                                · {{ __('frontend.customer.dashboard.valid_until') }}
                                {{ $latestQuote->valid_until->format('d M Y') }}
                            @endif
                        </div>

                    </div>

                    <div class="col-12 col-md-4 text-md-end">

                        @if(in_array($latestQuote->status, ['active', 'sent', 'viewed', 'pending']))

                            <a href="{{ route('customer.quotes') }}"
                               class="btn"
                               style="background: var(--cta-orange); color: #fff; border-radius: 12px; padding: 12px 24px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(230,90,0,0.3);">

                                <i class="fa-solid fa-thumbs-up"></i>
                                {{ __('frontend.customer.dashboard.review_accept') }}

                            </a>

                        @elseif($latestQuote->status === 'completed')

                            <a href="{{ route('customer.projects') }}"
                               class="btn"
                               style="background: #fff; color: var(--primary-blue); border-radius: 12px; padding: 12px 24px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">

                                <i class="fa-solid fa-hard-hat"></i>
                                {{ __('frontend.customer.dashboard.view_project') }}

                            </a>

                        @else

                            <a href="{{ route('customer.quotes') }}"
                               class="btn"
                               style="background: rgba(255,255,255,0.2); color: #fff; border-radius: 12px; padding: 12px 24px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(255,255,255,0.3);">

                                <i class="fa-solid fa-eye"></i>
                                {{ __('frontend.customer.dashboard.view_details') }}

                            </a>

                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="sc-top">
                    <span class="sc-icon" style="background:#eef2f7;color:var(--primary-blue);"><i class="fa-solid fa-hard-hat"></i></span>
                    <span class="sc-badge" style="background:#dce1ff;color:var(--primary-blue);">{{ __('frontend.customer.dashboard.status_active') }}</span>
                </div>
                <div class="sc-number">{{ str_pad($activeProjects->count(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sc-label">{{ __('frontend.customer.dashboard.active_projects') }}</div>
            </div>
            <div class="sc-footer" style="color:var(--primary-blue);" onclick="location.href='{{ route('customer.projects') }}'">
                {{ __('frontend.customer.dashboard.view_all_projects') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="sc-top">
                    <span class="sc-icon" style="background:#fef5ed;color:var(--cta-orange);"><i class="fa-solid fa-file-lines"></i></span>
                    <span class="sc-badge" style="background:#fef5ed;color:var(--cta-orange);">{{ __('frontend.customer.dashboard.status_pending') }}</span>
                </div>
                <div class="sc-number">{{ str_pad($pendingQuotes->count(), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sc-label">{{ __('frontend.customer.dashboard.pending_quotes') }}</div>
            </div>
            <div class="sc-footer" style="color:var(--cta-orange);" onclick="location.href='{{ route('customer.quotes') }}'">
                {{ __('frontend.customer.dashboard.review_quote') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="sc-top">
                    <span class="sc-icon" style="background:#eef2f7;color:var(--primary-blue);"><i class="fa-solid fa-calendar"></i></span>
                    <span class="sc-badge" style="background:#e2e8f0;color:#475569;">{{ __('frontend.customer.dashboard.status_upcoming') }}</span>
                </div>
                <div class="sc-number">{{ $nextAppointment ? $nextAppointment->scheduled_at->format('M d') : __('frontend.customer.dashboard.no_appointments_short') }}</div>
                <div class="sc-label">{{ __('frontend.customer.dashboard.next_appointment') }}</div>
            </div>
            <div class="sc-footer" style="color:var(--primary-blue);" onclick="location.href='{{ route('customer.appointments') }}'">
                {{ __('frontend.customer.dashboard.manage_booking') }} <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        @if($featuredProject)
        <div class="project-card">
            <div class="pc-img">
                <img src="{{ $featuredProject->cover_image ?: ($featuredProject->image ?: asset('front/images/hero.jfif')) }}" alt="{{ $featuredProject->name }}" />
                <div class="pc-overlay">
                    <h5>{{ $featuredProject->name }}</h5>
                    <p>{{ __('frontend.customer.dashboard.phase') }} {{ $featuredProject->milestones->count() ? $featuredProject->milestones->where('status', 'completed')->count() + 1 : 1 }}: {{ $featuredProject->milestones->where('status', 'in_progress')->first()?->title ?? ($featuredProject->milestones->first()?->title ?? __('frontend.customer.dashboard.in_progress')) }}</p>
                </div>
            </div>
            <div class="pc-body">
                <div class="status-row">
                    <div>
                        <div class="sr-label">{{ __('frontend.customer.dashboard.current_status') }}</div>
                        <div class="sr-value" style="color:var(--cta-orange);">
                            <span class="fa-solid fa-circle" style="font-size:8px;color:var(--cta-orange);margin-right:6px;"></span>
                            @php $projStatus = $featuredProject->status === 'completed' ? __('frontend.customer.dashboard.project_completed') : __('frontend.customer.dashboard.project_active'); @endphp
                            {{ $projStatus }} — {{ $featuredProject->end_date ? __('frontend.customer.dashboard.est') . ' ' . $featuredProject->end_date->format('M d, Y') : __('frontend.customer.dashboard.on_schedule') }}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="sr-label">{{ __('frontend.customer.dashboard.est_completion') }}</div>
                        <div class="sr-value" style="color:var(--primary-blue);">{{ $featuredProject->end_date?->format('F d, Y') ?? __('frontend.customer.dashboard.tbd') }}</div>
                    </div>
                </div>
                <div class="project-timeline">
                    @foreach($featuredProject->milestones as $milestone)
                    @php
                        $dotClass = $milestone->status === 'completed' ? 'done' : ($milestone->status === 'in_progress' ? 'active' : 'pending');
                        $icon = $milestone->status === 'completed' ? 'fa-solid fa-check' : ($milestone->status === 'in_progress' ? 'fa-solid fa-spinner' : 'fa-solid fa-clock');
                        $dateStr = $milestone->completed_date?->format('M d, Y') ?? ($milestone->due_date?->format('M d, Y') ?? '');
                        $desc = $milestone->status === 'completed' ? __('frontend.customer.dashboard.completed') : ($milestone->status === 'in_progress' ? __('frontend.customer.dashboard.in_progress') : __('frontend.customer.dashboard.upcoming_milestone'));
                        if ($milestone->status === 'in_progress' && $featuredProject->progress) {
                            $desc = __('frontend.customer.dashboard.in_progress') . ' — ' . $featuredProject->progress . '%';
                        }
                    @endphp
                    <div class="tl-item">
                        <div class="tl-dot {{ $dotClass }}"><i class="{{ $icon }}"></i></div>
                        <div class="tl-c">
                            <h6>{{ $milestone->title }}</h6>
                            <p>{{ $dateStr ? $dateStr : $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="project-card">
            <div class="pc-body text-center py-5">
                <i class="fa-solid fa-hard-hat" style="font-size:48px;color:#e2e8f0;margin-bottom:16px;"></i>
                <h5 style="color:var(--primary-blue);">{{ __('frontend.customer.dashboard.no_active_projects') }}</h5>
                <p style="color:#94a3b8;">{{ __('frontend.customer.dashboard.no_active_projects_desc') }}</p>
            </div>
        </div>
        @endif
    </div>
    <div class="col-12 col-lg-5 d-flex flex-column gap-4">
        <div class="expert-card">
            <h6>{{ __('frontend.customer.dashboard.your_project_expert') }}</h6>
            <div class="expert-info">
                <div class="e-avatar"><i class="fa-solid fa-user-tie"></i></div>
                <div>
                    <h5>{{ $customer->contact_name }}</h5>
                    <p>{{ $customer->company_name ?? __('frontend.customer.dashboard.valued_customer') }}</p>
                </div>
            </div>
            <div class="btn-row">
                <button class="btn-exp primary" onclick="location.href='{{ route('customer.tickets') }}'"><i class="fa-solid fa-paper-plane me-2"></i>{{ __('frontend.customer.dashboard.send_message') }}</button>
                <button class="btn-exp outline" onclick="location.href='{{ route('customer.appointments') }}'"><i class="fa-solid fa-calendar me-2"></i>{{ __('frontend.customer.dashboard.schedule_visit') }}</button>
            </div>
        </div>
        <div class="docs-card">
            <div class="dc-header">
                <h6>{{ __('frontend.customer.dashboard.recent_projects') }}</h6>
                <a onclick="location.href='{{ route('customer.projects') }}'">{{ __('frontend.customer.dashboard.view_all') }}</a>
            </div>
            <div class="d-flex flex-column gap-2">
                @forelse($projects as $project)
                <div class="doc-item">
                    <div class="di-left">
                        <i class="fa-solid fa-hard-hat" style="color:var(--primary-blue);"></i>
                        <div class="di-info">
                            <p>{{ 'PRJ-' . str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</p>
                            <span>{{ $project->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right di-dl" onclick="location.href='{{ route('customer.projects') }}'"></i>
                </div>
                @empty
                <div class="doc-item">
                    <div class="di-left">
                        <i class="fa-solid fa-hard-hat"></i>
                        <div class="di-info">
                            <p>{{ __('frontend.customer.dashboard.no_projects') }}</p>
                            <span>{{ __('frontend.customer.dashboard.no_projects_desc') }}</span>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<footer class="c-footer">
    <span>© {{ date('Y') }} AZ Aluminium. All rights reserved.</span>
    <span>{!! __('frontend.customer.made_with_love', ['heart' => '<i class="fa-solid fa-heart" style="color:var(--cta-orange);"></i>']) !!}</span>
</footer>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
        Toast.fire({ icon: 'success', title: '{{ __('frontend.customer.welcome', ['name' => $customer->contact_name]) }}!' });
    });
</script>
@endpush
