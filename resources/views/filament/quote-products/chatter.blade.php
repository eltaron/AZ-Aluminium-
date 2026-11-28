{{-- Odoo-style chatter: log a note, and the product history (created / field changes / notes). --}}
<div class="qp-chatter">
    <style>
        .qp-chatter { margin-top: 24px; border-radius: 14px; border: 1px solid rgba(148, 163, 184, .25); padding: 16px; }
        .qp-chatter-form { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 18px; }
        .qp-chatter-form textarea { flex: 1; min-height: 44px; border-radius: 10px; border: 1px solid rgba(148, 163, 184, .4); background: transparent; padding: 8px 12px; font-size: 14px; }
        .qp-log { display: flex; gap: 12px; padding: 10px 0; border-top: 1px solid rgba(148, 163, 184, .15); }
        .qp-avatar { width: 32px; height: 32px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            font-size: 13px; font-weight: 800; color: #fff; background: rgb(var(--primary-600)); }
        .qp-meta { font-size: 12px; color: #94a3b8; }
        .qp-meta strong { color: inherit; font-weight: 700; }
        .qp-body { font-size: 14px; margin-top: 2px; }
        .qp-change-new { color: rgb(var(--primary-500)); font-weight: 700; }
        .qp-note { padding: 6px 10px; border-radius: 8px; background: rgba(245, 158, 11, .1); display: inline-block; white-space: pre-line; }
        .qp-name { font-size: 22px !important; font-weight: 800 !important; }
    </style>

    <div class="qp-chatter-form">
        <span class="qp-avatar">{{ strtoupper(\Illuminate\Support\Str::substr(auth()->user()?->name ?? '?', 0, 1)) }}</span>
        <textarea wire:model="chatterNote" placeholder="{{ admin_t('Log an internal note…') }}"></textarea>
        <x-filament::button wire:click="postNote" size="sm" icon="heroicon-m-pencil-square">{{ admin_t('Log note') }}</x-filament::button>
    </div>

    @forelse ($logs as $log)
        <div class="qp-log">
            <span class="qp-avatar">{{ strtoupper(\Illuminate\Support\Str::substr($log->user?->name ?? 'S', 0, 1)) }}</span>
            <div class="min-w-0">
                <div class="qp-meta"><strong>{{ $log->user?->name ?? admin_t('System') }}</strong> · {{ $log->created_at?->diffForHumans() }}</div>
                <div class="qp-body">
                    @if ($log->type === 'created')
                        {{ admin_t('Product created') }}
                    @elseif ($log->type === 'note')
                        <span class="qp-note">{{ $log->body }}</span>
                    @else
                        <span>{{ $log->old_value !== '' && $log->old_value !== null ? $log->old_value : '—' }}</span>
                        → <span class="qp-change-new">{{ $log->new_value !== '' && $log->new_value !== null ? $log->new_value : '—' }}</span>
                        <span class="qp-meta">({{ admin_t($log->field) }})</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="qp-meta">{{ admin_t('No history yet.') }}</div>
    @endforelse
</div>
