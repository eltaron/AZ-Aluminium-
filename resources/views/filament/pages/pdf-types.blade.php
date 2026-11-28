<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pdfTypes as $key => $type)
            <div class="fi-card rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6 flex flex-col gap-4">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="fi-w-10 fi-h-10 flex items-center justify-center rounded-lg bg-primary-50 dark:bg-primary-400/10">
                            <x-heroicon-o-document-text class="fi-w-5 fi-h-5 text-primary-600 dark:text-primary-400" />
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ $type['name'] }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $type['file'] }}</p>
                        </div>
                    </div>
                    <a href="{{ route('filament.admin.resources.pdf-submissions.index') }}?tableFilters[pdf_type][value]={{ $key }}"
                       class="fi-badge rounded-full bg-gray-500/10 px-2 py-0.5 text-xs font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-500/20 transition">
                        {{ $type['submissions_count'] }} {{ __('admin.pdf_types.submissions') }}
                    </a>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 flex-1">{{ $type['description'] }}</p>

                <div class="flex items-center gap-2 pt-2 border-t border-gray-100 dark:border-white/10">
                    <a href="{{ $type['public_url'] }}" target="_blank"
                       class="fi-btn fi-btn-size-sm inline-flex items-center justify-center gap-1 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-950/10 hover:bg-gray-50 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10 dark:hover:bg-white/10">
                        <x-heroicon-o-eye class="w-4 h-4" />
                        {{ __('admin.pdf_types.view') }}
                    </a>

                    <button type="button" onclick="navigator.clipboard.writeText('{{ $type['public_url'] }}').then(() => {{ 'window.dispatchEvent(new CustomEvent(\'notify\', { detail: { type: \'success\', message: \'Link copied!\' } }))' }})"
                            class="fi-btn fi-btn-size-sm inline-flex items-center justify-center gap-1 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-950/10 hover:bg-gray-50 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10 dark:hover:bg-white/10">
                        <x-heroicon-o-clipboard-document class="w-4 h-4" />
                        {{ __('admin.pdf_types.copy_link') }}
                    </button>

                    <a href="{{ route('filament.admin.resources.pdf-submissions.index') }}?tableFilters[pdf_type][value]={{ $key }}"
                       class="fi-btn fi-btn-size-sm ml-auto inline-flex items-center justify-center gap-1 rounded-lg bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 dark:bg-primary-500 dark:hover:bg-primary-400">
                        <x-heroicon-o-list-bullet class="w-4 h-4" />
                        {{ __('admin.pdf_types.view_submissions') }}
                    </a>
                </div>
                @if($type['definition_id'])
                    <div class="pt-2 border-t border-gray-100 dark:border-white/10">
                        <a href="{{ route('filament.admin.resources.form-definitions.edit', $type['definition_id']) }}"
                           class="fi-btn fi-btn-size-sm inline-flex items-center justify-center gap-1 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-950/10 hover:bg-gray-50 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10 dark:hover:bg-white/10">
                            <x-heroicon-o-pencil-square class="w-4 h-4" />
                            {{ __('admin.pdf_types.manage_form') }}
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
