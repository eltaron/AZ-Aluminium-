<x-filament-panels::page>
    @php
        $stages = $this->stages();
        $customers = $this->customers()->groupBy('stage');
        $activityTypes = \App\Models\CrmActivity::TYPES;

        $channelConfig = [
            'whatsapp' => ['icon' => 'heroicon-o-chat-bubble-oval-left-ellipsis', 'dot' => '#22c55e', 'badge' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 ring-emerald-200 dark:ring-emerald-800', 'label' => __('admin.conversations.whatsapp')],
            'facebook' => ['icon' => 'heroicon-o-chat-bubble-left-right', 'dot' => '#3b82f6', 'badge' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 ring-blue-200 dark:ring-blue-800', 'label' => __('admin.conversations.messenger')],
            'email'    => ['icon' => 'heroicon-o-envelope', 'dot' => '#eab308', 'badge' => 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-amber-200 dark:ring-amber-800', 'label' => __('admin.conversations.email')],
            'web'      => ['icon' => 'heroicon-o-globe-alt', 'dot' => '#6b7280', 'badge' => 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-gray-200 dark:ring-gray-700', 'label' => __('admin.conversations.web')],
        ];
        $getChannel = fn($ch) => $channelConfig[$ch] ?? $channelConfig['web'];

        $statusConfig = [
            'draft'     => 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 ring-gray-200 dark:ring-gray-700',
            'pending'   => 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-amber-200 dark:ring-amber-800',
            'sent'      => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 ring-blue-200 dark:ring-blue-800',
            'viewed'    => 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 ring-yellow-200 dark:ring-yellow-800',
            'active'    => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 ring-emerald-200 dark:ring-emerald-800',
            'accepted'  => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 ring-emerald-200 dark:ring-emerald-800',
            'completed' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 ring-emerald-200 dark:ring-emerald-800',
            'rejected'  => 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 ring-rose-200 dark:ring-rose-800',
            'closed'    => 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 ring-gray-200 dark:ring-gray-700',
        ];
    @endphp

    <style>
        [x-cloak] { display: none !important; }

        /* Scrollbar */
        .board-scroll::-webkit-scrollbar { height: 8px; width: 8px; }
        .board-scroll::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 8px; }
        .dark .board-scroll::-webkit-scrollbar-thumb { background: #4b5563; }
        .board-scroll::-webkit-scrollbar-track { background: transparent; }

        /* Drag states */
        .kanban-card.dragging { opacity: 0.4; }
        .kanban-column.drag-over { background-color: #e0f2fe !important; }
        .dark .kanban-column.drag-over { background-color: rgba(59, 130, 246, 0.15) !important; }

        /* =============================
           Spacing System (4px base)
           ============================= */
        :root {
            --space-1: 4px;  --space-2: 8px;  --space-3: 12px;  --space-4: 16px;
            --space-5: 20px; --space-6: 24px; --space-8: 32px; --space-10: 40px;
        }

        /* Board */
        .kb-board {
            padding: 0 0 var(--space-4);
            gap: var(--space-4);
        }

        /* Column */
        .kb-column { width: 304px; }
        .kb-column-header {
            padding: var(--space-3) var(--space-4);
            gap: var(--space-2);
        }
        .kb-column-title { gap: var(--space-2); }
        .kb-count-badge {
            padding: 2px var(--space-3);
        }
        .kb-column-body {
            padding: var(--space-3);
        }
        .kb-column-body > * + * { margin-top: var(--space-3); }
        .kb-empty { padding: var(--space-4); }

        /* Card */
        .kb-card { padding: var(--space-4); }
        .kb-card-top { gap: var(--space-2); }
        .kb-card-actions { gap: var(--space-1); }
        .kb-icon-btn { padding: var(--space-2); }
        .kb-dropdown {
            inset-inline-start: 0; top: 36px;
            padding: var(--space-1);
        }
        .kb-dropdown-item {
            gap: var(--space-2);
            padding: var(--space-2) var(--space-3);
        }
        .kb-badge {
            padding: 2px var(--space-3);
        }
        .kb-card-name { margin-top: var(--space-3); }
        .kb-card-contact { margin-top: var(--space-1); }
        .kb-card-channel {
            margin-top: var(--space-3);
            gap: var(--space-2);
        }
        .kb-channel-badge {
            gap: var(--space-2);
            padding: 2px var(--space-3);
        }
        .kb-unread-badge {
            margin-inline-start: auto;
            padding: 0 var(--space-2);
        }
        .kb-last-message { margin-top: var(--space-2); }
        .kb-no-channel { margin-top: var(--space-3); }
        .kb-no-chip { padding: 2px var(--space-3); }
        .kb-card-footer {
            margin-top: var(--space-4);
            padding-top: var(--space-3);
            gap: var(--space-2);
        }
        .kb-avatar-stack { gap: var(--space-2); }

        /* Drawer */
        .kb-drawer-header {
            padding: var(--space-4) var(--space-5);
            gap: var(--space-3);
        }
        .kb-drawer-header-left { gap: var(--space-3); }
        .kb-drawer-avatar { height: 44px; width: 44px; }
        .kb-drawer-title { gap: var(--space-2); }
        .kb-drawer-subtitle { margin-top: 2px; }
        .kb-drawer-actions { gap: var(--space-1); }
        .kb-drawer-action-btn { padding: var(--space-2); }
        .kb-drawer-contact {
            padding: var(--space-3) var(--space-5);
            column-gap: var(--space-4);
            row-gap: var(--space-1);
        }
        .kb-contact-item { gap: var(--space-2); }
        .kb-drawer-tabs {
            padding: var(--space-3) var(--space-4);
            gap: var(--space-2);
        }
        .kb-tab {
            gap: var(--space-2);
            padding: var(--space-2) var(--space-4);
        }
        .kb-tab-unread { padding: 0 var(--space-2); }
        .kb-channel-strip {
            padding: var(--space-3) var(--space-5);
            gap: var(--space-2);
        }
        .kb-channel-chip {
            gap: var(--space-2);
            padding: var(--space-1) var(--space-3);
        }
        .kb-status-chip { padding: 2px var(--space-3); }

        /* Thread */
        .kb-thread { padding: var(--space-4); }
        .kb-thread > * + * { margin-top: var(--space-3); }
        .kb-message-row { display: flex; }
        .kb-message-row-out { justify-content: flex-end; }
        .kb-message {
            max-width: 80%;
            padding: var(--space-3) var(--space-4);
        }
        .kb-message-time { margin-top: var(--space-2); }

        /* Empty states */
        .kb-empty-state {
            padding: var(--space-8) var(--space-4);
            gap: var(--space-4);
        }
        .kb-empty-icon { height: 64px; width: 64px; }
        .kb-empty-text { margin-top: var(--space-1); }
        .kb-empty-actions { gap: var(--space-3); }
        .kb-empty-action {
            gap: var(--space-2);
            padding: var(--space-3) var(--space-4);
        }
        .kb-no-messages { padding-top: var(--space-8); }

        /* Reply */
        .kb-reply { padding: var(--space-4); }
        .kb-reply-inner { gap: var(--space-3); }
        .kb-reply textarea { padding: var(--space-3) var(--space-4); }
        .kb-send-btn { height: 44px; width: 44px; }

        /* ===== CRM redesign ===== */
        /* summary + filters share one compact bar so the pipeline gets the space */
        .crm-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 16px; margin-bottom: 12px; }
        .crm-kpis { display: flex; flex-wrap: wrap; gap: 8px; }
        .crm-kpi { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 12px 0 6px; border-radius: 12px; background: #fff;
            border: 1px solid rgba(15, 23, 42, .08); box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
        .crm-kpi-icon { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 8px;
            color: var(--tone); background: color-mix(in srgb, var(--tone) 12%, transparent); flex-shrink: 0; }
        .crm-kpi-label { font-size: 12px; color: #64748b; white-space: nowrap; }
        .crm-kpi-value { font-size: 14px; font-weight: 800; color: #0f172a; white-space: nowrap; }
        .dark .crm-kpi { background: rgba(255, 255, 255, .04); border-color: rgba(255, 255, 255, .08); }
        .dark .crm-kpi-label { color: #94a3b8; }
        .dark .crm-kpi-value { color: #f1f5f9; }

        .crm-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; flex: 1 1 520px; }
        .crm-search { display: flex; align-items: center; gap: 8px; flex: 1 1 260px; max-width: 380px; padding: 0 12px; height: 38px;
            border-radius: 12px; background: #fff; border: 1px solid rgba(15, 23, 42, .12); color: #94a3b8; }
        .crm-search:focus-within { border-color: rgb(var(--primary-500)); box-shadow: 0 0 0 3px rgba(var(--primary-500), .15); }
        .crm-search input { border: 0; outline: 0; background: transparent; width: 100%; font-size: 14px; color: #0f172a; box-shadow: none; padding: 0; }
        .crm-search input:focus { box-shadow: none; }
        .dark .crm-search { background: rgba(255, 255, 255, .04); border-color: rgba(255, 255, 255, .12); }
        .dark .crm-search input { color: #f1f5f9; }
        .crm-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .crm-chip { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 12px; border-radius: 999px; font-size: 12px;
            font-weight: 600; color: #475569; background: #fff; border: 1px solid rgba(15, 23, 42, .12); transition: all .15s; }
        .crm-chip:hover { border-color: rgba(15, 23, 42, .25); }
        .crm-chip.is-active { color: #fff; background: rgb(var(--primary-600)); border-color: rgb(var(--primary-600)); }
        .dark .crm-chip { color: #cbd5e1; background: rgba(255, 255, 255, .04); border-color: rgba(255, 255, 255, .12); }
        .dark .crm-chip.is-active { color: #fff; background: rgb(var(--primary-600)); }
        .crm-dot { display: inline-block; width: 8px; height: 8px; border-radius: 999px; flex-shrink: 0; }

        .crm-col { flex: 1 0 300px; min-width: 300px; max-width: 420px; border-radius: 18px; background: #f1f5f9; border: 1px solid rgba(15, 23, 42, .06);
            border-top: 4px solid var(--stage); transition: background .15s, box-shadow .15s; }
        .crm-col.drag-over { background: color-mix(in srgb, var(--stage) 12%, #f1f5f9); box-shadow: 0 0 0 2px var(--stage) inset; }
        .dark .crm-col { background: rgba(255, 255, 255, .03); border-color: rgba(255, 255, 255, .06); border-top-color: var(--stage); }
        .dark .crm-col.drag-over { background: color-mix(in srgb, var(--stage) 18%, transparent); }
        .crm-board { height: calc(100vh - 13.5rem); min-height: 560px; padding: 12px; border-radius: 20px; gap: 14px;
            background: rgba(15, 23, 42, .025); border: 1px solid rgba(15, 23, 42, .06); }
        .dark .crm-board { background: rgba(255, 255, 255, .02); border-color: rgba(255, 255, 255, .06); }
        .crm-col { max-height: 100%; }
        .crm-col-header { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 12px 14px 2px; }
        .crm-col-title { font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dark .crm-col-title { color: #f1f5f9; }
        .crm-count { font-size: 11px; font-weight: 700; padding: 1px 8px; border-radius: 999px; color: #475569; background: #fff; }
        .dark .crm-count { color: #cbd5e1; background: rgba(255, 255, 255, .08); }
        .crm-col-value { padding: 0 14px 10px; font-size: 12px; font-weight: 600; color: #64748b; }
        .crm-col-body { padding: 4px 10px 12px; display: flex; flex-direction: column; gap: 10px; }

        .crm-card { position: relative; cursor: grab; padding: 12px; border-radius: 14px; background: #fff;
            border: 1px solid rgba(15, 23, 42, .07); box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
            transition: transform .15s, box-shadow .15s; border-inline-start: 4px solid var(--priority); }
        .crm-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -12px rgba(15, 23, 42, .35); }
        .crm-card.dragging { opacity: .45; transform: rotate(1.5deg); }
        .dark .crm-card { background: #18181b; border-color: rgba(255, 255, 255, .08); border-inline-start-color: var(--priority); }
        .crm-card-head { display: flex; align-items: flex-start; gap: 10px; }
        .crm-avatar { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 12px;
            font-size: 13px; font-weight: 800; color: var(--stage); background: color-mix(in srgb, var(--stage) 16%, transparent); flex-shrink: 0; }
        .crm-card-name { font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .crm-card-sub { font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dark .crm-card-name { color: #f1f5f9; }
        .dark .crm-card-sub { color: #94a3b8; }
        .crm-card-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 10px; }
        .crm-pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px;
            color: #475569; background: #f1f5f9; }
        .dark .crm-pill { color: #cbd5e1; background: rgba(255, 255, 255, .06); }
        .crm-unread { margin-inline-start: auto; min-width: 20px; height: 20px; padding: 0 6px; display: inline-flex; align-items: center;
            justify-content: center; border-radius: 999px; font-size: 11px; font-weight: 800; color: #fff; background: #ef4444; }
        .crm-last { margin-top: 8px; font-size: 12px; color: #64748b; font-style: italic; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .crm-card-foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 10px; padding-top: 10px;
            border-top: 1px dashed rgba(15, 23, 42, .1); }
        .dark .crm-card-foot { border-top-color: rgba(255, 255, 255, .1); }
        .crm-value { font-size: 14px; font-weight: 800; color: rgb(var(--primary-600)); }
        .dark .crm-value { color: rgb(var(--primary-400)); }
        .crm-mini { display: inline-flex; align-items: center; gap: 3px; font-size: 11px; font-weight: 700; color: #64748b; padding: 2px 6px;
            border-radius: 8px; background: #f8fafc; }
        .dark .crm-mini { color: #94a3b8; background: rgba(255, 255, 255, .05); }
        .crm-assignee { width: 24px; height: 24px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 700; color: #fff; background: rgb(var(--primary-600)); object-fit: cover; }
        .crm-assignee.is-empty { color: #94a3b8; background: transparent; border: 1px dashed #cbd5e1; }

        .crm-icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 8px;
            color: #94a3b8; transition: background .15s, color .15s; }
        .crm-icon-btn:hover { background: #f1f5f9; color: #334155; }
        .crm-icon-btn.is-primary { color: rgb(var(--primary-600)); }
        .dark .crm-icon-btn:hover { background: rgba(255, 255, 255, .08); color: #e2e8f0; }
        .crm-menu { position: absolute; top: 32px; z-index: 30; width: 220px; padding: 4px; border-radius: 12px; background: #fff;
            box-shadow: 0 16px 40px -12px rgba(15, 23, 42, .35); border: 1px solid rgba(15, 23, 42, .08); }
        .dark .crm-menu { background: #27272a; border-color: rgba(255, 255, 255, .1); }
        .crm-menu-item { display: flex; width: 100%; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 8px; font-size: 13px;
            color: #334155; text-align: start; }
        .crm-menu-item:hover { background: #f1f5f9; }
        .crm-menu-item svg { color: #94a3b8; }
        .crm-menu-item.is-danger, .crm-menu-item.is-danger svg { color: #dc2626; }
        .crm-menu-item.is-warning, .crm-menu-item.is-warning svg { color: #b45309; }
        .dark .crm-menu-item { color: #e2e8f0; }
        .dark .crm-menu-item:hover { background: rgba(255, 255, 255, .06); }
        .crm-empty { padding: 22px 10px; text-align: center; font-size: 12px; color: #94a3b8; border: 2px dashed rgba(15, 23, 42, .1); border-radius: 12px; }
        .dark .crm-empty { border-color: rgba(255, 255, 255, .1); }
        .crm-add-stage { width: 220px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
            border-radius: 18px; border: 2px dashed rgba(15, 23, 42, .15); color: #94a3b8; font-size: 13px; font-weight: 600; transition: all .15s; }
        .crm-add-stage:hover { color: rgb(var(--primary-600)); border-color: rgb(var(--primary-500)); background: rgba(var(--primary-500), .05); }
        .dark .crm-add-stage { border-color: rgba(255, 255, 255, .15); }
    </style>

    {{-- ============ SUMMARY ============ --}}
    @php
        $allCards = $customers->flatten(1);
        $summary = $this->summary($allCards);
        $money = fn ($v) => \Illuminate\Support\Number::currency((float) $v, 'EUR'); // same format as the card values
        $kpis = [
            ['icon' => 'heroicon-o-users', 'label' => admin_t('Customers in pipeline'), 'value' => $summary['customers'], 'tone' => '#2563eb'],
            ['icon' => 'heroicon-o-banknotes', 'label' => admin_t('Pipeline value'), 'value' => $money($summary['value']), 'tone' => '#059669'],
            ['icon' => 'heroicon-o-fire', 'label' => admin_t('High priority'), 'value' => $summary['high'], 'tone' => '#dc2626'],
            ['icon' => 'heroicon-o-chat-bubble-left-ellipsis', 'label' => admin_t('Unread messages'), 'value' => $summary['unread'], 'tone' => '#d97706'],
            ['icon' => 'heroicon-o-clipboard-document-check', 'label' => admin_t('Open activities'), 'value' => $summary['activities'], 'tone' => '#7c3aed'],
        ];
        $priorities = collect(config('customer_lifecycle.priorities'))->keys();
    @endphp


    {{-- ============ KANBAN BOARD ============ --}}
    <div x-data="{
        draggedId: null,
        hoverColumn: null,
        search: '',
        priority: 'all',
        visible(card) {
            const q = this.search.trim().toLowerCase();
            return (this.priority === 'all' || card.dataset.priority === this.priority)
                && (q === '' || card.dataset.search.includes(q));
        },
        dragStart(event, id) {
            this.draggedId = id;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', String(id));
            event.currentTarget.classList.add('dragging');
        },
        dragEnd(event) {
            event.currentTarget.classList.remove('dragging');
            this.draggedId = null;
            this.hoverColumn = null;
        },
        drop(event, stage) {
            event.preventDefault();
            const id = this.draggedId ?? event.dataTransfer.getData('text/plain');
            this.draggedId = null;
            this.hoverColumn = null;
            if (id) {
                $wire.moveStage(id, stage);
            }
        },
    }">
        <div class="crm-topbar">
        <div class="crm-toolbar">
            <label class="crm-search">
                <x-filament::icon icon="heroicon-m-magnifying-glass" class="h-4 w-4" />
                <input type="search" x-model.debounce.150ms="search" placeholder="{{ admin_t('Search customers…') }}" />
            </label>
            <div class="crm-chips">
                <button type="button" class="crm-chip" :class="priority === 'all' && 'is-active'" @click="priority = 'all'">{{ admin_t('All') }}</button>
                @foreach ($priorities as $p)
                    <button type="button" class="crm-chip" :class="priority === '{{ $p }}' && 'is-active'" @click="priority = '{{ $p }}'">
                        <span class="crm-dot" style="background: {{ \App\Support\CustomerLifecycle::priorityColor($p) }}"></span>
                        {{ \App\Support\CustomerLifecycle::priorityLabelFor($p) }}
                    </button>
                @endforeach
            </div>
        </div>
        <div class="crm-kpis">
            @foreach ($kpis as $kpi)
                <div class="crm-kpi" style="--tone: {{ $kpi['tone'] }}" title="{{ $kpi['label'] }}">
                    <span class="crm-kpi-icon"><x-filament::icon :icon="$kpi['icon']" class="h-4 w-4" /></span>
                    <span class="crm-kpi-label">{{ $kpi['label'] }}</span>
                    <span class="crm-kpi-value">{{ $kpi['value'] }}</span>
                </div>
            @endforeach
        </div>
        </div>

        <div class="board-scroll crm-board flex items-stretch overflow-x-auto">
        @foreach ($stages as $stage)
            @php $stageCards = $customers[$stage['key']] ?? collect(); @endphp
            <div class="kanban-column crm-col flex shrink-0 flex-col"
                style="--stage: {{ $stage['color'] }}"
                :class="hoverColumn === '{{ $stage['key'] }}' ? 'drag-over' : ''"
                @dragover.prevent="hoverColumn = '{{ $stage['key'] }}'; event.dataTransfer.dropEffect = 'move'"
                @dragleave="hoverColumn = null" @drop.prevent="drop($event, '{{ $stage['key'] }}')">
                <div class="crm-col-header">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="crm-dot" style="background: {{ $stage['color'] }}"></span>
                        <h3 class="crm-col-title" title="{{ $stage['description'] }}">{{ $stage['name'] }}</h3>
                        <span class="crm-count">{{ $stage['count'] }}</span>
                    </div>
                    <div class="relative" x-data="{ open: false }" @click.stop>
                        <button type="button" @click="open = !open" class="crm-icon-btn" title="{{ __('admin.resources.customers.more_options') }}">
                            <x-filament::icon icon="heroicon-o-ellipsis-horizontal" class="h-4 w-4" />
                        </button>
                        <div x-show="open" x-cloak x-transition @click.outside="open = false" class="crm-menu" style="inset-inline-end: 0;">
                            <button type="button" wire:click="reorderStage({{ $stage['id'] }}, 'up'); open = false" class="crm-menu-item">
                                <x-filament::icon icon="heroicon-o-arrow-left" class="h-4 w-4" /> {{ __('admin.resources.customers.move_left') }}
                            </button>
                            <button type="button" wire:click="reorderStage({{ $stage['id'] }}, 'down'); open = false" class="crm-menu-item">
                                <x-filament::icon icon="heroicon-o-arrow-right" class="h-4 w-4" /> {{ __('admin.resources.customers.move_right') }}
                            </button>
                            <button type="button" wire:click="deleteStage({{ $stage['id'] }}); open = false"
                                wire:confirm="{{ __('admin.resources.customers.delete_stage') }}?" class="crm-menu-item is-danger">
                                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" /> {{ __('admin.resources.customers.delete_stage') }}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="crm-col-value">{{ $money($stageCards->sum('value_raw')) }}</div>

                <div class="board-scroll crm-col-body flex-1 overflow-y-auto">
                    @forelse ($stageCards as $customer)
                        @php
                            $avatar = $customer['assigned_avatar'];
                            $avatarSrc = $avatar ? (filter_var($avatar, FILTER_VALIDATE_URL) ? $avatar : asset($avatar)) : null;
                            $ch = $getChannel($customer['channel'] ?? 'web');
                        @endphp

                        <div draggable="true" data-kanban-card="{{ $customer['id'] }}"
                            data-priority="{{ $customer['priority'] }}" data-search="{{ $customer['search'] }}"
                            x-show="visible($el)"
                            @dragstart="dragStart($event, {{ $customer['id'] }})" @dragend="dragEnd($event)"
                            class="kanban-card crm-card" style="--priority: {{ $customer['priority_color'] }}">
                            <div class="crm-card-head">
                                <span class="crm-avatar">{{ $customer['initials'] ?: '?' }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="crm-card-name" title="{{ $customer['name'] }}">{{ $customer['name'] }}</p>
                                    @if ($customer['contact'] && $customer['contact'] !== $customer['name'])
                                        <p class="crm-card-sub">{{ $customer['contact'] }}</p>
                                    @endif
                                </div>
                                <div class="relative flex items-center" x-data="{ open: false }" @click.stop>
                                    <button type="button" wire:click="openChat({{ $customer['id'] }})" class="crm-icon-btn is-primary"
                                        aria-label="{{ __('admin.conversations.chat') }}" title="{{ __('admin.conversations.chat') }}">
                                        <x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-4 w-4" />
                                    </button>
                                    <button type="button" @click="open = !open" class="crm-icon-btn" aria-label="{{ __('admin.resources.customers.more_options') }}">
                                        <x-filament::icon icon="heroicon-o-ellipsis-vertical" class="h-4 w-4" />
                                    </button>
                                    <div x-show="open" x-cloak x-transition @click.outside="open = false" class="crm-menu" style="inset-inline-end: 0;">
                                        <button type="button" wire:click="openChat({{ $customer['id'] }}); open = false" class="crm-menu-item">
                                            <x-filament::icon icon="heroicon-o-document-magnifying-glass" class="h-4 w-4" /> {{ __('admin.resources.customers.view_details') }}
                                        </button>
                                        <a href="{{ $customer['quote_create_url'] }}" class="crm-menu-item">
                                            <x-filament::icon icon="heroicon-o-document-plus" class="h-4 w-4" /> {{ __('admin.resources.customers.create_quote') }}
                                        </a>
                                        <a href="{{ $customer['appointment_create_url'] }}" class="crm-menu-item">
                                            <x-filament::icon icon="heroicon-o-calendar" class="h-4 w-4" /> {{ __('admin.resources.customers.schedule_meeting') }}
                                        </a>
                                        <button type="button" wire:click="openActivityFor({{ $customer['id'] }}); open = false" class="crm-menu-item">
                                            <x-filament::icon icon="heroicon-o-clipboard-document-list" class="h-4 w-4" /> {{ __('admin.resources.customers.add_activity') }}
                                        </button>
                                        <a href="{{ $customer['edit_url'] }}" class="crm-menu-item">
                                            <x-filament::icon icon="heroicon-o-pencil-square" class="h-4 w-4" /> {{ __('admin.resources.customers.edit') }}
                                        </a>
                                        <button type="button" wire:click="archiveCustomer({{ $customer['id'] }}); open = false"
                                            wire:confirm="{{ admin_t('Archive this customer? All quotes, orders and other records are kept.') }}"
                                            class="crm-menu-item is-warning">
                                            <x-filament::icon icon="heroicon-o-archive-box-arrow-down" class="h-4 w-4" /> {{ admin_t('Archive') }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="crm-card-meta">
                                <span class="crm-pill" style="color: {{ $customer['priority_color'] }}; background: {{ $customer['priority_bg'] }};">
                                    <span class="crm-dot" style="background: {{ $customer['priority_color'] }}"></span>{{ $customer['priority_label'] }}
                                </span>
                                @if ($customer['channel'])
                                    <span class="crm-pill">
                                        <span class="crm-dot" style="background: {{ $ch['dot'] }}"></span>{{ $ch['label'] }}@if ($customer['messages_count'] > 0) · {{ $customer['messages_count'] }}@endif
                                    </span>
                                @endif
                                @if (($customer['unread_count'] ?? 0) > 0)
                                    <span class="crm-unread" title="{{ admin_t('Unread messages') }}">{{ $customer['unread_count'] }}</span>
                                @endif
                            </div>

                            @if ($customer['last_message'])
                                <p class="crm-last">“{{ \Illuminate\Support\Str::limit($customer['last_message'], 70) }}”</p>
                            @endif

                            <div class="crm-card-foot">
                                <span class="crm-value">{{ $customer['value'] }}</span>
                                <div class="flex items-center gap-1.5">
                                    @if (($customer['pending_activities'] ?? 0) > 0)
                                        <span class="crm-mini" title="{{ __('admin.resources.customers.activities') }}">
                                            <x-filament::icon icon="heroicon-o-clipboard-document-list" class="h-3.5 w-3.5" />{{ $customer['pending_activities'] }}
                                        </span>
                                    @endif
                                    @if (count($customer['quotes'] ?? []) > 0)
                                        <span class="crm-mini" title="{{ __('admin.labels.quotes') }}">
                                            <x-filament::icon icon="heroicon-o-document-text" class="h-3.5 w-3.5" />{{ count($customer['quotes']) }}
                                        </span>
                                    @endif
                                    @if ($customer['assigned_name'])
                                        @if ($avatarSrc)
                                            <img src="{{ $avatarSrc }}" alt="{{ $customer['assigned_name'] }}" class="crm-assignee" title="{{ $customer['assigned_name'] }}">
                                        @else
                                            <span class="crm-assignee" title="{{ $customer['assigned_name'] }}">{{ strtoupper(\Illuminate\Support\Str::substr($customer['assigned_name'], 0, 1)) }}</span>
                                        @endif
                                    @else
                                        <span class="crm-assignee is-empty" title="{{ __('admin.resources.customers.unassigned') }}">
                                            <x-filament::icon icon="heroicon-o-user" class="h-3.5 w-3.5" />
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="crm-empty">{{ __('admin.resources.customers.no_customers') }}</div>
                    @endforelse
                </div>
            </div>
        @endforeach

            <button type="button" wire:click="mountAction('newStage')" class="crm-add-stage">
                <x-filament::icon icon="heroicon-o-plus-circle" class="h-8 w-8" />
                <span>{{ __('admin.resources.customers.new_stage') }}</span>
            </button>
        </div>
    </div>

    {{-- ============ CHAT DRAWER ============ --}}
    <div x-data="{
        open: false,
        initDrawer() {
            this.open = $wire.selectedCustomerId !== null;
            $wire.$watch('selectedCustomerId', (value) => {
                this.open = value !== null;
                if (this.open) {
                    this.$nextTick(() => this.markRead());
                    this.scrollThread();
                }
            });
            window.addEventListener('chat-updated', () => {
                this.$nextTick(() => this.markRead());
                this.scrollThread();
            });
        },
        markRead() {
            if ($wire.activeConversationId) {
                $wire.markConversationRead($wire.activeConversationId);
            }
        },
        scrollThread() {
            this.$nextTick(() => {
                const el = this.$refs.thread;
                if (el) el.scrollTop = el.scrollHeight;
            });
        },
        closeDrawer() {
            this.open = false;
            $wire.closeChat();
        },
    }" x-init="initDrawer()" x-show="open" x-cloak x-transition.opacity.duration.150ms
        class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-gray-900/40 dark:bg-black/60" @click="closeDrawer()"></div>

        <div x-transition class="absolute inset-y-0 end-0 flex w-full max-w-xl flex-col bg-white shadow-2xl dark:bg-gray-800"
            wire:poll.5s.visible="markConversationRead" wire:key="drawer-{{ $this->selectedCustomerId ?? 'none' }}">
            @if ($this->chatCustomerDetail)
                {{-- Header --}}
                <div class="kb-drawer-header flex items-start justify-between border-b border-gray-200 dark:border-white/10">
                    <div class="kb-drawer-header-left flex min-w-0 items-center">
                        <div class="kb-drawer-avatar inline-flex shrink-0 items-center justify-center rounded-full bg-primary-600 text-sm font-bold text-white">
                            {{ strtoupper(Str::substr($this->chatCustomerDetail['name'], 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <div class="kb-drawer-title flex items-center gap-2">
                                <h3 class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">{{ $this->chatCustomerDetail['name'] }}</h3>
                                <span class="kb-badge inline-flex shrink-0 items-center rounded-full text-[10px] font-semibold ring-1"
                                    style="background-color: {{ $this->chatCustomerDetail['priority_bg'] }}; color: {{ $this->chatCustomerDetail['priority_color'] }}; border-color: {{ $this->chatCustomerDetail['priority_border'] }}">
                                    {{ $this->chatCustomerDetail['priority_label'] }}
                                </span>
                            </div>
                            <p class="kb-drawer-subtitle truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ $this->chatCustomerDetail['stage_label'] }}
                                @if ($this->chatCustomerDetail['city']) · {{ $this->chatCustomerDetail['city'] }} @endif
                            </p>
                        </div>
                    </div>

                    <div class="kb-drawer-actions flex shrink-0 items-center gap-1">
                        <button type="button" wire:click="openActivityFor({{ $this->chatCustomerDetail['id'] }})"
                            class="kb-drawer-action-btn inline-flex items-center justify-center rounded-md bg-primary-600 px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-primary-700"
                            title="{{ __('admin.resources.customers.add_activity') }}">
                            <x-filament::icon icon="heroicon-o-clipboard-document-list" class="h-4 w-4" />
                        </button>
                        <a href="{{ $this->chatCustomerDetail['quote_create_url'] }}"
                            class="kb-drawer-action-btn inline-flex items-center justify-center rounded-md text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/10 dark:hover:text-gray-300"
                            title="{{ __('admin.resources.customers.create_quote') }}">
                            <x-filament::icon icon="heroicon-o-document-plus" class="h-5 w-5" />
                        </a>
                        <a href="{{ $this->chatCustomerDetail['edit_url'] }}"
                            class="kb-drawer-action-btn inline-flex items-center justify-center rounded-md text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/10 dark:hover:text-gray-300"
                            title="{{ __('admin.resources.customers.edit') }}">
                            <x-filament::icon icon="heroicon-o-pencil-square" class="h-5 w-5" />
                        </a>
                        <button type="button" @click="closeDrawer()"
                            class="kb-drawer-action-btn inline-flex items-center justify-center rounded-md text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/10 dark:hover:text-gray-300"
                            aria-label="{{ __('admin.conversations.close') }}">
                            <x-filament::icon icon="heroicon-o-x-mark" class="h-5 w-5" />
                        </button>
                    </div>
                </div>

                {{-- Customer contact quick info --}}
                <div class="kb-drawer-contact flex flex-wrap items-center border-b border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/5">
                    @if ($this->chatCustomerDetail['phone'])
                        <span class="kb-contact-item inline-flex items-center text-xs text-gray-600 dark:text-gray-300">
                            <x-filament::icon icon="heroicon-o-phone" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                            {{ $this->chatCustomerDetail['phone'] }}
                        </span>
                    @endif
                    @if ($this->chatCustomerDetail['email'])
                        <span class="kb-contact-item inline-flex min-w-0 items-center text-xs text-gray-600 dark:text-gray-300">
                            <x-filament::icon icon="heroicon-o-envelope" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                            <span class="truncate">{{ $this->chatCustomerDetail['email'] }}</span>
                        </span>
                    @endif
                    <span class="kb-contact-item inline-flex items-center text-xs text-gray-600 dark:text-gray-300">
                        <x-filament::icon icon="heroicon-o-currency-euro" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                        {{ $this->chatCustomerDetail['value'] }}
                    </span>
                </div>

                {{-- CRM Records --}}
                @php $recordLabels = [
                    'quotes' => 'Quotes',
                    'orders' => 'Orders',
                    'invoices' => 'Invoices',
                    'projects' => 'Projects',
                    'appointments' => 'Appointments',
                    'measurements' => 'Measurements',
                    'warranty_claims' => 'Warranty claims',
                    'pdf_submissions' => 'PDF submissions',
                    'contact_messages' => 'Messages',
                    'activities' => 'Activities',
                ]; @endphp
                <div class="border-b border-gray-200 px-5 py-3 dark:border-white/10">
                    <div class="mb-2 flex items-center gap-2">
                        <x-filament::icon icon="heroicon-o-folder" class="h-4 w-4 text-gray-400" />
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ __('admin.resources.customers.records') }}</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($recordLabels as $key => $label)
                            @if (($this->chatCustomerDetail['records'][$key] ?? 0) > 0)
                                <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-600 ring-1 ring-gray-200 dark:bg-white/10 dark:text-gray-300 dark:ring-white/10">
                                    {{ $label }}
                                    <span class="text-primary-600 dark:text-primary-400">{{ $this->chatCustomerDetail['records'][$key] }}</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- CRM Activities --}}
                <div class="border-b border-gray-200 px-5 py-3 dark:border-white/10">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-filament::icon icon="heroicon-o-clipboard-document-list" class="h-4 w-4 text-gray-400" />
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ __('admin.resources.customers.activities') }}</span>
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-bold text-gray-600 ring-1 ring-gray-200 dark:bg-white/10 dark:text-gray-300 dark:ring-white/10">{{ count($this->customerActivities) }}</span>
                        </div>
                        <button type="button" wire:click="openActivityFor({{ $this->chatCustomerDetail['id'] }})"
                            class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-[10px] font-semibold text-primary-600 transition hover:bg-primary-50 dark:text-primary-400 dark:hover:bg-white/10">
                            <x-filament::icon icon="heroicon-o-plus" class="h-3.5 w-3.5" />
                            {{ __('admin.resources.customers.add_activity') }}
                        </button>
                    </div>

                    <div class="board-scroll flex max-h-56 flex-col gap-2 overflow-y-auto">
                        @forelse ($this->customerActivities as $activity)
                            <div wire:key="crm-activity-{{ $activity->id }}"
                                class="flex items-start justify-between gap-2 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 dark:border-white/10 dark:bg-white/5">
                                <div class="flex min-w-0 flex-col">
                                    <div class="flex items-center gap-1.5">
                                        <span class="rounded bg-primary-100 px-1.5 py-0.5 text-[9px] font-bold uppercase text-primary-700 dark:bg-primary-500/15 dark:text-primary-300">{{ $activity->typeLabel() }}</span>
                                        @if ($activity->completed_at)
                                            <span class="text-[9px] font-semibold text-emerald-600 dark:text-emerald-400">{{ __('admin.resources.customers.mark_done') }}</span>
                                        @endif
                                    </div>
                                    <span class="mt-1 truncate text-xs font-semibold text-gray-800 dark:text-gray-100">{{ $activity->title }}</span>
                                    @if ($activity->notes)
                                        <span class="truncate text-[10px] text-gray-500 dark:text-gray-400">{{ $activity->notes }}</span>
                                    @endif
                                    <span class="mt-0.5 text-[9px] text-gray-400 dark:text-gray-500">
                                        {{ $activity->user?->name }}
                                        @if ($activity->due_at) · {{ $activity->due_at->format('Y-m-d H:i') }} @endif
                                    </span>
                                </div>
                                <button type="button"
                                    wire:click="{{ $activity->completed_at ? 'reopenActivity' : 'completeActivity' }}({{ $activity->id }})"
                                    class="shrink-0 rounded-md p-1 text-gray-400 transition hover:bg-white hover:text-primary-600 dark:hover:bg-white/10"
                                    title="{{ $activity->completed_at ? __('admin.resources.customers.reopen') : __('admin.resources.customers.mark_done') }}">
                                    <x-filament::icon :icon="$activity->completed_at ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-check'" class="h-4 w-4" />
                                </button>
                            </div>
                        @empty
                            <p class="py-2 text-center text-[11px] text-gray-400 dark:text-gray-500">{{ __('admin.resources.customers.no_activities') }}</p>
                        @endforelse
                    </div>
                </div>

                {{-- Customer Quotes --}}
                @if (!empty($this->chatCustomerDetail['quotes']) && count($this->chatCustomerDetail['quotes']) > 0)
                    <div class="border-b border-gray-200 bg-white px-5 py-3 dark:border-white/10 dark:bg-gray-800">
                        <div class="mb-2 flex items-center gap-2">
                            <x-filament::icon icon="heroicon-o-document-text" class="h-4 w-4 text-gray-400" />
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Veranda Quotes</span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-1 ring-amber-200 dark:ring-amber-800">{{ count($this->chatCustomerDetail['quotes']) }}</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            @foreach ($this->chatCustomerDetail['quotes'] as $quote)
                                <a href="{{ $quote['view_url'] }}" class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 transition hover:bg-gray-100 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-gray-800 dark:text-gray-100">{{ $quote['number'] }}</span>
                                            <span class="inline-flex items-center rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $statusConfig[$quote['status']] ?? 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 ring-gray-200 dark:ring-gray-700' }}">
                                                {{ ucfirst($quote['status']) }}
                                            </span>
                                        </div>
                                        @if ($quote['width'] && $quote['depth'])
                                            <span class="text-[10px] text-gray-400 dark:text-gray-500">{{ $quote['width'] }}m × {{ $quote['depth'] }}m = {{ $quote['area'] }} m²</span>
                                        @endif
                                    </div>
                                    <span class="text-xs font-bold text-primary-600 dark:text-primary-400">€{{ number_format($quote['total'], 0, ',', '.') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Conversation tabs --}}
                @if (count($this->chatConversations) > 1)
                    <div class="board-scroll kb-drawer-tabs flex overflow-x-auto border-b border-gray-200 dark:border-white/10">
                        @foreach ($this->chatConversations as $conversation)
                            @php $ch = $getChannel($conversation['channel']); @endphp
                            <button type="button" wire:click="selectConversation({{ $conversation['id'] }})"
                                class="kb-tab inline-flex shrink-0 items-center gap-2 rounded-full text-xs font-medium transition"
                                :class="$wire.activeConversationId === {{ $conversation['id'] }} ?
                                    'bg-primary-600 text-white shadow-sm' :
                                    'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-white/10 dark:text-gray-300 dark:hover:bg-white/20'">
                                <x-filament::icon :icon="$ch['icon']" class="h-3.5 w-3.5" />
                                {{ $ch['label'] }}
                                @if ($conversation['unread_count'] > 0)
                                    <span class="kb-tab-unread inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">{{ $conversation['unread_count'] }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif

                @php $activeConv = $this->chatConversations->firstWhere('id', $this->activeConversationId); @endphp

                {{-- Active channel strip --}}
                @if ($activeConv)
                    @php $ch = $getChannel($activeConv['channel']); @endphp
                    <div class="kb-channel-strip flex items-center gap-3 border-b border-gray-200 dark:border-white/10">
                        <span class="kb-channel-chip inline-flex items-center gap-2 rounded-full text-xs font-semibold ring-1 {{ $ch['badge'] }}">
                            <x-filament::icon :icon="$ch['icon']" class="h-3.5 w-3.5" />
                            {{ $ch['label'] }}
                        </span>
                        <span class="flex-1 truncate text-xs text-gray-500 dark:text-gray-400">{{ $activeConv['contact_identifier'] }}</span>
                        @if ($activeConv['status'] === 'closed')
                            <span class="kb-status-chip inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-800 text-[10px] font-medium text-gray-500 dark:text-gray-400 ring-1 ring-gray-200 dark:ring-gray-700 px-2 py-0.5">{{ __('admin.conversations.closed') }}</span>
                        @endif
                    </div>
                @endif

                {{-- Thread --}}
                <div class="board-scroll kb-thread flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900/50" x-ref="thread">
                    @forelse ($this->chatThread as $message)
                        <div class="{{ $message->direction === 'inbound' ? 'kb-message-row' : 'kb-message-row kb-message-row-out' }}" wire:key="msg-{{ $message->id }}">
                            <div class="kb-message inline-flex flex-col rounded-2xl text-sm shadow-sm
                                {{ $message->direction === 'inbound'
                                    ? 'bg-white text-gray-800 ring-1 ring-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:ring-white/10'
                                    : ($message->status === 'failed'
                                        ? 'bg-red-50 text-red-700 ring-1 ring-red-200 dark:bg-red-500/15 dark:text-red-400 dark:ring-red-500/30'
                                        : 'bg-primary-600 text-white') }}">
                                <p class="whitespace-pre-wrap break-words">{{ $message->body }}</p>
                                <p class="kb-message-time text-[10px] {{ $message->direction === 'inbound' ? 'text-gray-400 dark:text-gray-500' : 'text-white/70' }}">
                                    {{ $message->created_at->format('H:i') }}
                                    @if ($message->direction === 'outbound' && $message->status === 'failed') · {{ __('admin.conversations.failed_tag') }} @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        @if (count($this->chatConversations) === 0)
                            <div class="kb-empty-state flex h-full flex-col items-center justify-center text-center p-6">
                                <div class="kb-empty-icon inline-flex items-center justify-center rounded-full bg-primary-50 dark:bg-primary-500/10">
                                    <x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-8 w-8 text-primary-400" />
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('admin.conversations.no_conversations') }}</p>
                                    <p class="kb-empty-text text-xs text-gray-400 dark:text-gray-500 mt-1">{{ __('admin.conversations.no_conversations_hint') }}</p>
                                </div>
                                <div class="kb-empty-actions flex flex-wrap justify-center gap-2">
                                    <button type="button" wire:click="startConversation('whatsapp')" class="kb-empty-action inline-flex items-center gap-2 rounded-lg bg-emerald-600 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-700">
                                        <x-filament::icon icon="heroicon-o-chat-bubble-oval-left-ellipsis" class="h-4 w-4" /> WhatsApp
                                    </button>
                                    <button type="button" wire:click="startConversation('email')" class="kb-empty-action inline-flex items-center gap-2 rounded-lg bg-primary-600 text-sm font-medium text-white shadow-sm transition hover:bg-primary-700">
                                        <x-filament::icon icon="heroicon-o-envelope" class="h-4 w-4" /> Email
                                    </button>
                                </div>
                            </div>
                        @else
                            <p class="kb-no-messages text-center text-sm text-gray-400 dark:text-gray-500 py-8">{{ __('admin.conversations.no_messages') }}</p>
                        @endif
                    @endforelse
                </div>

                {{-- Reply box --}}
                @if (count($this->chatConversations) > 0)
                    <form wire:submit.prevent="sendReply" class="kb-reply border-t border-gray-200 bg-white dark:border-white/10 dark:bg-gray-800">
                        <div class="kb-reply-inner flex items-end gap-3">
                            <textarea wire:model="chatBody" rows="2" placeholder="{{ __('admin.conversations.reply_placeholder') }}" class="flex-1 resize-none rounded-xl border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100" @keydown.enter.exact.prevent="$wire.sendReply()"></textarea>
                            <button type="submit" class="kb-send-btn inline-flex shrink-0 items-center justify-center rounded-xl bg-primary-600 text-white shadow-sm transition hover:bg-primary-700" aria-label="{{ __('admin.conversations.send') }}">
                                <x-filament::icon icon="heroicon-o-paper-airplane" class="h-5 w-5" />
                            </button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>
</x-filament-panels::page>