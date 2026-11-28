<x-filament-widgets::widget>
    <x-filament::section :heading="admin_t('Customer activity')" :description="$today . ' ' . admin_t('today')" icon="heroicon-o-bolt">
        @if ($events->isEmpty())
            <div class="py-8 text-center text-sm text-gray-500">{{ admin_t('No customer activity yet') }}</div>
        @else
            <ol class="relative space-y-3 border-s border-gray-200 ps-5 dark:border-white/10">
                @foreach ($events as $event)
                    @php
                        $color = ['success' => '#10b981', 'info' => '#3b82f6', 'warning' => '#f59e0b', 'danger' => '#ef4444', 'gray' => '#94a3b8'][$event->color()] ?? '#94a3b8';
                    @endphp
                    <li class="relative">
                        <span class="absolute -start-[1.95rem] top-0.5 flex h-6 w-6 items-center justify-center rounded-full ring-4 ring-white dark:ring-gray-900"
                            style="background: {{ $color }}1f; color: {{ $color }}">
                            <x-filament::icon :icon="$event->icon()" class="h-3.5 w-3.5" />
                        </span>
                        @if ($event->url)<a href="{{ $event->url }}" class="block rounded-lg p-1 -m-1 hover:bg-gray-50 dark:hover:bg-white/5">@endif
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $event->title() }}</span>
                                <time class="shrink-0 text-xs text-gray-400" title="{{ $event->created_at?->format('d-m-Y H:i') }}">{{ $event->created_at?->locale(app()->getLocale())->diffForHumans(short: true) }}</time>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $event->text() }}</p>
                        @if ($event->url)</a>@endif
                    </li>
                @endforeach
            </ol>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
