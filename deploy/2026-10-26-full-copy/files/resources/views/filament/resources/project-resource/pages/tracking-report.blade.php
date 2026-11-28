<x-filament-panels::page>
    @php
        $project = $this->project();
        $stages = $this->stages();
        $activities = $this->activities();
        $stats = $this->stageStats();
        $current = $this->currentStage();
        $totalDays = $this->totalDays();

        $statusConfig = [
            'pending'      => ['dot' => 'bg-gray-300 dark:bg-gray-600', 'badge' => 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-gray-200 dark:ring-gray-700', 'text' => 'Pending'],
            'in_progress'  => ['dot' => 'bg-amber-500 ring-amber-200 dark:ring-amber-900', 'badge' => 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-amber-200 dark:ring-amber-800', 'text' => 'In Progress'],
            'completed'    => ['dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 ring-emerald-200 dark:ring-emerald-800', 'text' => 'Completed'],
            'skipped'      => ['dot' => 'bg-rose-400', 'badge' => 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 ring-rose-200 dark:ring-rose-800', 'text' => 'Skipped'],
        ];

        $getStatus = fn($status) => $statusConfig[$status] ?? $statusConfig['pending'];
    @endphp

    <div class="space-y-6 p-4 sm:p-6 lg:p-8">
        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {{-- Current Stage --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 p-5 sm:p-6 transition-shadow hover:shadow-md">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Current Stage</p>
                <p class="mt-1.5 text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100 truncate">
                    {{ $current?->label ?? '—' }}
                </p>
                @if($current)
                    <span class="mt-2 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1
                        {{ $getStatus($current->status)['badge'] }}">
                        {{ $getStatus($current->status)['text'] }}
                    </span>
                @endif
            </div>

            {{-- Progress --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 p-5 sm:p-6 transition-shadow hover:shadow-md">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Overall Progress</p>
                <div class="mt-1.5 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-bold text-primary-600 dark:text-primary-400">{{ $project->progress }}%</span>
                    <div class="flex-1 h-2 mt-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden">
                        <div class="h-full rounded-full bg-primary-500 transition-all duration-500" style="width: {{ min(100, max(0, $project->progress)) }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Stages Completed --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 p-5 sm:p-6 transition-shadow hover:shadow-md">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Stages Completed</p>
                <p class="mt-1.5 text-3xl sm:text-4xl font-bold text-gray-900 dark:text-gray-100">
                    {{ $stats['completed'] }}<span class="text-base sm:text-lg font-normal text-gray-500 dark:text-gray-400"> / {{ $stats['total'] }}</span>
                </p>
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <span class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ $stats['active'] }} active
                    </span>
                    <span class="mx-1.5 text-gray-300 dark:text-gray-600">·</span>
                    <span class="text-gray-500 dark:text-gray-400">{{ $stats['skipped'] }} skipped</span>
                </p>
            </div>

            {{-- Total Duration --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 p-5 sm:p-6 transition-shadow hover:shadow-md">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Duration</p>
                <p class="mt-1.5 text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100">
                    {{ App\Support\ProjectLifecycle::humanDuration($totalDays) }}
                </p>
                @if($totalDays > 0)
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">~{{ number_format($totalDays, 1) }} days</p>
                @endif
            </div>
        </div>

        {{-- Progress Overview & Stage Timeline --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-[2fr_1fr]">
            {{-- Stage Timeline --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Stage Timeline</h3>
                        <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $stages->count() }} stages</span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if($stages->isEmpty())
                        <div class="text-center py-12">
                            <x-filament::icon icon="heroicon-o-clipboard-document-list" class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" />
                            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">No stages defined for this project</p>
                        </div>
                    @else
                        <ol class="relative border-s border-gray-200 dark:border-gray-700 space-y-8">
                            @foreach ($stages as $index => $stage)
                                @php
                                    $cfg = $getStatus($stage->status);
                                    $isLast = $loop->last;
                                    $isFirst = $loop->first;
                                @endphp
                                <li class="relative ms-6">
                                    {{-- Timeline connector --}}
                                    <span class="absolute -start-[9px] top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700 {{ $isLast ? 'hidden' : '' }}"></span>

                                    {{-- Stage Dot --}}
                                    <span class="absolute -start-[9px] mt-1 flex h-4 w-4 items-center justify-center rounded-full ring-4 ring-white dark:ring-gray-900 {{ $cfg['dot'] }} z-10 flex-shrink-0">
                                        @if ($stage->status === 'completed')
                                            <svg class="h-2.5 w-2.5 text-white" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd" />
                                            </svg>
                                        @elseif ($stage->status === 'in_progress')
                                            <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        @endif
                                    </span>

                                    <div class="pb-2 last:pb-0">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                            <div class="flex items-center gap-2.5 flex-wrap">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $stage->label }}</p>

                                                @if ($stage->status === 'in_progress')
                                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 ring-1 ring-amber-200 dark:ring-amber-800">
                                                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-500" aria-hidden="true"></span>
                                                        Active
                                                    </span>
                                                @endif
                                            </div>

                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase ring-1 whitespace-nowrap {{ $cfg['badge'] }}">
                                                {{ $cfg['text'] }}
                                            </span>
                                        </div>

                                        @if ($stage->description)
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ $stage->description }}</p>
                                        @endif

                                        <div class="mt-3 flex flex-col sm:flex-row flex-wrap gap-x-4 gap-y-1.5 text-xs text-gray-500 dark:text-gray-400">
                                            @if ($stage->started_at)
                                                <span class="flex items-center gap-1.5">
                                                    <x-filament::icon icon="heroicon-o-play-circle" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                                                    <span class="font-medium text-gray-600 dark:text-gray-300">Started:</span>
                                                    {{ $stage->started_at->format('d M Y, H:i') }}
                                                </span>
                                            @endif
                                            @if ($stage->completed_at)
                                                <span class="flex items-center gap-1.5">
                                                    <x-filament::icon icon="heroicon-o-check-circle" class="h-3.5 w-3.5 text-emerald-500" />
                                                    <span class="font-medium text-gray-600 dark:text:text-gray-300">Completed:</span>
                                                    {{ $stage->completed_at->format('d M Y, H:i') }}
                                                </span>
                                            @endif
                                            @if ($stage->durationDays() !== null)
                                                <span class="flex items-center gap-1.5">
                                                    <x-filament::icon icon="heroicon-o-clock" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                                                    <span class="font-medium text-gray-600 dark:text-gray-300">Duration:</span>
                                                    {{ App\Support\ProjectLifecycle::humanDuration($stage->durationDays()) }}
                                                </span>
                                            @endif
                                            @if ($stage->assignedTo)
                                                <span class="flex items-center gap-1.5">
                                                    <x-filament::icon icon="heroicon-o-user" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                                                    <span class="font-medium text-gray-600 dark:text-gray-300">By:</span>
                                                    {{ $stage->assignedTo->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            {{-- Activity Log --}}
            <div class="card bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Activity Log</h3>
                        <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $activities->count() }} entries</span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if($activities->isEmpty())
                        <div class="text-center py-12">
                            <x-filament::icon icon="heroicon-o-clock" class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" />
                            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">No activity recorded yet</p>
                        </div>
                    @else
                        <ul class="space-y-4" role="list">
                            @foreach ($activities as $activity)
                                <li class="group relative">
                                    <div class="flex gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400">
                                            <x-filament::icon icon="heroicon-o-user-circle" class="h-5 w-5" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1.5">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $activity->label }}</p>
                                            </div>
                                            <div class="mt-1 flex flex-col sm:flex-row sm:items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                @if ($activity->user)
                                                    <span class="flex items-center gap-1 font-medium text-gray-700 dark:text-gray-300">
                                                        <x-filament::icon icon="heroicon-o-user" class="h-3 w-3 text-gray-400 dark:text-gray-500" />
                                                        {{ $activity->user->name }}
                                                    </span>
                                                    <span class="text-gray-300 dark:text-gray-600">·</span>
                                                @endif
                                                <time class="flex items-center gap-1 whitespace-nowrap">
                                                    <x-filament::icon icon="heroicon-o-clock" class="h-3 w-3" />
                                                    {{ $activity->happened_at->format('d M Y, H:i') }}
                                                </time>
                                            </div>
                                            @if ($activity->description)
                                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-100 dark:border-gray-800 pt-2">{{ $activity->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>