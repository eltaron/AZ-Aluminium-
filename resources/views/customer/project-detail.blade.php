@extends('layouts.customer')

@section('title', __('frontend.customer.project_detail.title'))

@push('styles')
<style>
.breadcrumb-custom { font-size: 13px; color: #94a3b8; display: flex; gap: 8px; align-items: center; margin-bottom: 12px; }
.breadcrumb-custom a { color: #94a3b8; text-decoration: none; }
.breadcrumb-custom a:hover { color: var(--primary-blue); }
.breadcrumb-custom span { color: var(--primary-blue); font-weight: 600; }

.project-header h1 { font-weight: 700; color: var(--primary-blue); font-size: 30px; margin: 0 0 4px; }
.project-header p { color: #64748b; margin: 0; font-size: 15px; }

.pc-status-badge { padding: 6px 18px; border-radius: 50px; font-size: 12px; font-weight: 600; }
.pc-status-badge.active { background: #cce5ff; color: #004085; }
.pc-status-badge.in_progress { background: #cce5ff; color: #004085; }
.pc-status-badge.completed { background: #d4edda; color: #155724; }

.detail-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px 36px; }
.detail-card .dc-title { font-weight: 600; color: var(--primary-blue); font-size: 16px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
.detail-card .dc-title a { font-size: 12px; color: var(--primary-blue); text-decoration: none; font-weight: 500; cursor: pointer; }
.detail-card .dc-title a:hover { text-decoration: underline; }

/* Project stages (repeateable milestones after the two fixed quote steps) */
.stage-list { display: flex; flex-direction: column; gap: 6px; }
.stage-item { display: flex; align-items: center; gap: 14px; padding: 14px 18px; border-radius: 14px; background: #f8fafc; border: 1px solid #f1f5f9; }
.stage-item .st-dot { width: 40px; height: 40px; min-width: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; }
.stage-item .st-dot.done { background: #10b981; }
.stage-item .st-dot.active { background: var(--cta-orange); }
.stage-item .st-dot.pending { background: #cbd5e1; color: #fff; }
.stage-item .st-info { flex: 1; }
.stage-item .st-info h6 { font-size: 14px; font-weight: 600; color: var(--primary-blue); margin: 0; }
.stage-item .st-info p { font-size: 12px; color: #94a3b8; margin: 0; }
.stage-item .st-date { font-size: 12px; color: #64748b; white-space: nowrap; }

/* Images grid */
.gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
.gallery-grid .g-item { aspect-ratio: 1; border-radius: 12px; overflow: hidden; position: relative; cursor: pointer; background: #f1f5f9; }
.gallery-grid .g-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
.gallery-grid .g-item:hover img { transform: scale(1.1); }
.gallery-grid .g-add { aspect-ratio: 1; border-radius: 12px; border: 2px dashed #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; cursor: pointer; transition: .3s; }
.gallery-grid .g-add:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
.gallery-grid .g-add i { font-size: 28px; margin-bottom: 6px; }
.gallery-grid .g-add span { font-size: 12px; font-weight: 500; }

/* Quote / order details table */
.q-detail-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.q-detail-table thead th { text-align: left; padding: 10px 12px; color: #64748b; font-weight: 600; background: #f8fafc; }
.q-detail-table tbody td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; }
.q-detail-table .qdt-total td { font-weight: 700; color: var(--primary-blue); border-top: 2px solid #e2e8f0; }

/* Quick actions (minimal, customer-correct) */
.quick-actions { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 28px; }
.quick-actions h5 { font-size: 14px; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; color: var(--primary-blue); margin-bottom: 16px; }
.quick-actions .qa-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-radius: 12px; background: #f8fafc; border: 1px solid #f1f5f9; margin-bottom: 8px; cursor: pointer; transition: .3s; text-decoration: none; }
.quick-actions .qa-item:hover { border-color: var(--primary-blue); }
.quick-actions .qa-item .qa-left { display: flex; align-items: center; gap: 12px; }
.quick-actions .qa-item .qa-left i { font-size: 18px; width: 22px; }
.quick-actions .qa-item .qa-left span { font-size: 13px; font-weight: 500; color: var(--primary-blue); }
.quick-actions .qa-item .qa-arrow { color: #94a3b8; font-size: 12px; }

@media (max-width: 992px) {
    .project-header h1 { font-size: 24px; }
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
    .detail-card { padding: 24px 20px; }
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
@endpush

@php
    $statusLabel = $project->status === 'completed'
        ? __('frontend.customer.project_status.completed')
        : __('frontend.customer.project_status.active');
    $statusBadgeClass = $project->status === 'completed' ? 'completed' : 'active';
    $ref = 'PRJ-' . str_pad($project->id, 4, '0', STR_PAD_LEFT);

    // Quote source: prefer the direct quote linked to the project, else via order
    $quote = $project->quote ?: $project->order?->quote;
    $order = $project->order;

    // Project photos (unified): project-level media + gallery items (admin, customer, technician uploads)
    $photos = collect();
    foreach ($project->getMedia('project_photos') as $media) {
        $photos->push(['url' => $media->getUrl()]);
    }
    foreach ($project->galleryItems as $gi) {
        $url = $gi->getFirstMediaUrl('gallery_images') ?: $gi->getFirstMediaUrl('gallery_thumbnails');
        if ($url) {
            $photos->push(['url' => $url]);
        }
    }

    // Quote approval date
    $quoteApprovedAt = $quote?->accepted_at;
@endphp

@section('content')
<div class="page-header" style="margin-bottom:0;">
    <div class="breadcrumb-custom">
        <a href="{{ route('customer.projects') }}">{{ __('frontend.customer.project_detail.breadcrumb_projects') }}</a> <i class="fa-solid fa-chevron-right" style="font-size:8px;"></i>
        <span>{{ $ref }}</span>
    </div>

    <div class="project-header d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h1>{{ $project->name }}</h1>
            <p><i class="fa-solid fa-location-dot me-1"></i> {{ $project->location ?? __('frontend.customer.project_detail.location_not_set') }}</p>
        </div>
        <span class="pc-status-badge {{ $statusBadgeClass }}" id="statusBadge">{{ $statusLabel }}</span>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">

        {{-- Project stages: quote submission -> quote approval -> repeatable work stages --}}
        <div class="detail-card">
            <div class="dc-title">{{ __('frontend.customer.project_detail.project_stages') }}</div>
            <div class="stage-list">
                <div class="stage-item">
                    <div class="st-dot done"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="st-info">
                        <h6>{{ __('frontend.customer.project_detail.stage_quote_submitted') }}</h6>
                        <p>{{ __('frontend.customer.project_detail.stage_quote_submitted_desc') }}</p>
                    </div>
                    <div class="st-date">{{ ($quote?->created_at ?? $project->created_at)->format('M d, Y') }}</div>
                </div>
                <div class="stage-item">
                    <div class="st-dot done"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="st-info">
                        <h6>{{ __('frontend.customer.project_detail.stage_quote_approved') }}</h6>
                        <p>{{ __('frontend.customer.project_detail.stage_quote_approved_desc') }}</p>
                    </div>
                    <div class="st-date">{{ ($quoteApprovedAt ?? $project->created_at)->format('M d, Y') }}</div>
                </div>

                @forelse($project->stages->sortBy('sort_order') as $stage)
                @php
                    $dotClass = $stage->status === 'completed' ? 'done' : ($stage->status === 'in_progress' ? 'active' : 'pending');
                    $icon = $stage->status === 'completed' ? 'fa-solid fa-circle-check' : ($stage->status === 'in_progress' ? 'fa-solid fa-spinner' : 'fa-solid fa-clock');
                    $stageDate = $stage->completed_at?->format('M d, Y') ?? ($stage->started_at?->format('M d, Y') ?? '—');
                @endphp
                <div class="stage-item">
                    <div class="st-dot {{ $dotClass }}"><i class="{{ $icon }}"></i></div>
                    <div class="st-info">
                        <h6>{{ $stage->label }}</h6>
                        @if($stage->description)<p>{{ $stage->description }}</p>@endif
                    </div>
                    <div class="st-date">{{ $stageDate }}</div>
                </div>
                @empty
                <div class="stage-item">
                    <div class="st-dot pending"><i class="fa-solid fa-clock"></i></div>
                    <div class="st-info">
                        <h6>{{ __('frontend.customer.project_detail.no_work_stages') }}</h6>
                        <p>{{ __('frontend.customer.project_detail.no_work_stages_desc') }}</p>
                    </div>
                    <div class="st-date">—</div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Gallery: unified project photos + real customer upload --}}
        <div class="detail-card">
            <div class="dc-title">
                <span>{{ __('frontend.customer.project_detail.project_photos') }}</span>
                <a id="uploadLink"><i class="fa-solid fa-image me-1"></i> {{ __('frontend.customer.project_detail.upload_photo') }}</a>
                <input type="file" id="galleryUpload" accept="image/*" style="display:none;" />
            </div>
            <div class="gallery-grid">
                @forelse($photos as $photo)
                <div class="g-item"><img src="{{ $photo['url'] }}" alt="Project photo" /><div class="g-label">{{ __('frontend.customer.project_detail.photo') }}</div></div>
                @empty
                <div class="g-item" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:13px;">
                    <span>{{ __('frontend.customer.project_detail.no_photos') }}</span>
                </div>
                @endforelse
                <div class="g-add" id="gAdd"><i class="fa-solid fa-plus"></i><span>{{ __('frontend.customer.project_detail.add_photos') }}</span></div>
            </div>
        </div>

        {{-- Project / quote details (sourced from the quote) --}}
        @if($quote)
        <div class="detail-card">
            <div class="dc-title"><span><i class="fa-solid fa-file-lines me-2" style="color:var(--primary-blue);"></i>{{ __('frontend.customer.project_detail.quote_details') }}</span></div>
            <table class="q-detail-table">
                <thead>
                    <tr>
                        <th>{{ __('frontend.customer.quotes.item') }}</th>
                        <th style="text-align:center;">{{ __('frontend.customer.quotes.qty') }}</th>
                        <th style="text-align:right;">{{ __('frontend.customer.quotes.price') }}</th>
                        <th style="text-align:right;">{{ __('frontend.customer.quotes.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quote->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td style="text-align:center;">{{ $item->quantity }}</td>
                        <td style="text-align:right;">{{ number_format((float) $item->unit_price, 2) }} {{ $quote->currency ?? 'EUR' }}</td>
                        <td style="text-align:right;">{{ number_format((float) $item->subtotal, 2) }} {{ $quote->currency ?? 'EUR' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="qdt-total"><td colspan="3" style="text-align:right;">{{ __('frontend.customer.quotes.total') }}</td><td style="text-align:right;">{{ number_format((float) $quote->total, 2) }} {{ $quote->currency ?? 'EUR' }}</td></tr>
                </tfoot>
            </table>
        </div>
        @elseif($order && $order->items->count())
        <div class="detail-card">
            <div class="dc-title"><span><i class="fa-solid fa-box me-2" style="color:var(--primary-blue);"></i>{{ __('frontend.customer.project_detail.order_section') }}</span></div>
            <table class="q-detail-table">
                <thead>
                    <tr>
                        <th>{{ __('frontend.customer.project_detail.order_items') }}</th>
                        <th style="text-align:center;">{{ __('frontend.customer.orders.qty') }}</th>
                        <th style="text-align:right;">{{ __('frontend.customer.project_detail.order_total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td style="text-align:center;">{{ $item->quantity }}</td>
                        <td style="text-align:right;">{{ number_format((float) $item->subtotal, 2) }} {{ $customer->currency ?? 'EUR' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="qdt-total"><td colspan="2" style="text-align:right;">{{ __('frontend.customer.quotes.total') }}</td><td style="text-align:right;">{{ number_format((float) $order->total, 2) }} {{ $customer->currency ?? 'EUR' }}</td></tr></tfoot>
            </table>
        </div>
        @endif
    </div>

    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
        {{-- Appointments (fresh from DB each load) --}}
        <div class="detail-card">
            <div class="dc-title"><span><i class="fa-solid fa-calendar-check me-2" style="color:var(--primary-blue);"></i>{{ __('frontend.customer.project_detail.appointments_section') }}</span></div>
            @forelse($appointments as $appt)
            @php $apStatus = $appt->status === 'completed' ? 'completed' : 'active'; @endphp
            <div style="display:flex;gap:14px;padding:14px 0;border-bottom:1px solid #f1f5f9;">
                <div style="width:44px;height:44px;min-width:44px;border-radius:12px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:var(--primary-blue);font-size:16px;"><i class="fa-solid {{ $appt->type === 'installation' ? 'fa-truck-fast' : 'fa-ruler-combined' }}"></i></div>
                <div style="flex:1;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span style="font-size:13px;font-weight:600;color:#334155;text-transform:capitalize;">{{ str_replace('_', ' ', $appt->type) }}</span>
                        <span class="pc-status-badge {{ $apStatus }}" style="font-size:10px;padding:3px 10px;">{{ __("frontend.customer.appointments.status_" . $appt->status) }}</span>
                    </div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px;"><i class="fa-solid fa-calendar me-1"></i>{{ $appt->scheduled_at?->format('M d, Y · H:i') ?? '—' }}</div>
                    @if($appt->location)<div style="font-size:12px;color:#94a3b8;margin-top:2px;"><i class="fa-solid fa-location-dot me-1"></i>{{ $appt->location }}</div>@endif
                </div>
            </div>
            @empty
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">{{ __('frontend.customer.project_detail.no_appointments') }}</p>
            @endforelse
        </div>

        {{-- Minimal customer-correct quick actions --}}
        <div class="quick-actions">
            <h5>{{ __('frontend.customer.project_detail.quick_actions') }}</h5>
            <a class="qa-item" href="{{ route('customer.invoices') }}">
                <div class="qa-left"><i class="fa-solid fa-credit-card" style="color:var(--primary-blue);"></i><span>{{ __('frontend.customer.project_detail.invoices') }}</span></div>
                <i class="fa-solid fa-chevron-right qa-arrow"></i>
            </a>
            <a class="qa-item" href="{{ route('customer.tickets') }}">
                <div class="qa-left"><i class="fa-solid fa-triangle-exclamation" style="color:var(--cta-orange);"></i><span>{{ __('frontend.customer.project_detail.report_issue') }}</span></div>
                <i class="fa-solid fa-chevron-right qa-arrow"></i>
            </a>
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
    const uploadUrl = '{{ route('customer.project.upload-photo', $project->id) }}';
    const csrf = '{{ csrf_token() }}';

    function triggerUpload() { document.getElementById('galleryUpload').click(); }
    document.getElementById('uploadLink').addEventListener('click', triggerUpload);
    document.getElementById('gAdd').addEventListener('click', triggerUpload);

    document.getElementById('galleryUpload').addEventListener('change', async function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('photo', file);
        try {
            const r = await fetch(uploadUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: fd });
            const j = await r.json();
            if (j.success) {
                Swal.fire({ title: '{{ __('frontend.customer.project_detail.photo_uploaded') }}', text: '{{ __('frontend.customer.project_detail.photo_uploaded_desc') }}', icon: 'success', confirmButtonColor: 'var(--primary-blue)' }).then(() => location.reload());
            } else {
                Swal.fire({ title: '{{ __('frontend.common.error') }}', text: j.message || '{{ __('frontend.common.error') }}', icon: 'error' });
            }
        } catch (err) {
            Swal.fire({ title: '{{ __('frontend.common.error') }}', text: '{{ __('frontend.common.network_error') }}', icon: 'error' });
        }
    });
</script>
@endpush
