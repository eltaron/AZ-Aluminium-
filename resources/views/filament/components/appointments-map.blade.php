<div
    data-appointment-map
    class="w-full rounded-xl border border-gray-200 overflow-hidden bg-white"
    x-data="appointmentMap({
        appointments: @js($appointments ?? []),
        typeColors: @js(['survey' => '#3b82f6', 'installation' => '#f97316', 'inspection' => '#a855f7', 'maintenance' => '#6b7280']),
        typeLabels: @js(['survey' => 'Survey', 'installation' => 'Installation', 'inspection' => 'Inspection', 'maintenance' => 'Maintenance']),
        statusColors: @js(['requested' => '#6366f1', 'scheduled' => '#3b82f6', 'in_progress' => '#f59e0b', 'completed' => '#10b981', 'cancelled' => '#ef4444']),
        statusLabels: @js(['requested' => 'Requested', 'scheduled' => 'Scheduled', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled']),
        initialLocation: @js($initialLocation ?? ''),
        initialLat: @js($latitude ?? null),
        initialLng: @js($longitude ?? null),
        mapId: 'appointments-map-' + Math.random().toString(36).slice(2, 12)
    })"
    x-init="init()"
    wire:ignore
>
    <style>
        .appt-map-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 10px 12px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; }
        .appt-map-search { position: relative; flex: 1; min-width: 200px; }
        .appt-map-search svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #94a3b8; pointer-events: none; }
        .appt-map-input { width: 100%; padding: 8px 10px 8px 34px; font-size: 13px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; background: #fff; color: #0f172a; }
        .appt-map-input:focus { border-color: #1b405e; box-shadow: 0 0 0 2px rgba(27, 64, 94, .12); }
        .appt-map-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; color: #1b405e; cursor: pointer; transition: .15s; }
        .appt-map-btn:hover { background: #f1f5f9; }
        .appt-map-legend { display: flex; flex-wrap: wrap; gap: 6px 16px; padding: 8px 12px; border-bottom: 1px solid #f1f5f9; font-size: 11px; color: #64748b; }
        .appt-map-legend .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px; vertical-align: middle; }
        .appt-map-canvas { position: relative; }
        .appt-map-loading { position: absolute; inset: 0; z-index: 500; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #64748b; font-size: 13px; }
        .appt-map-status { padding: 8px 12px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #64748b; }
        .appt-map-canvas .leaflet-container { z-index: 0; }
        @keyframes apptMapPulse { 0% { transform: scale(.5); opacity: .9; } 80%, 100% { transform: scale(1.6); opacity: 0; } }
        [x-cloak] { display: none !important; }
    </style>

    <div class="appt-map-toolbar">
        <div class="appt-map-search">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
            </svg>
            <input
                type="text"
                class="appt-map-input"
                x-model="searchQuery"
                @keydown.enter.prevent="search()"
                :placeholder="labels.searchPlaceholder"
            />
        </div>
        <button type="button" class="appt-map-btn" @click="search()" x-text="labels.search"></button>
        <button type="button" class="appt-map-btn" @click="locateMe()" x-text="labels.myLocation"></button>
        <button type="button" class="appt-map-btn" @click="fitAll()" x-text="labels.fitAll"></button>
    </div>

    <div class="appt-map-legend">
        <template x-for="item in legendItems" :key="item.key">
            <span>
                <span class="dot" :style="'background:' + item.color"></span>
                <span x-text="item.label"></span>
            </span>
        </template>
    </div>

    <div class="appt-map-canvas">
        <div :id="mapId" style="height: 480px; width: 100%;"></div>
        <div class="appt-map-loading" x-show="loading" x-text="labels.loading"></div>
    </div>

    <div class="appt-map-status" x-show="statusMessage" x-cloak x-text="statusMessage"></div>
</div>
