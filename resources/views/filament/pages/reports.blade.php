<x-filament-panels::page>
    @php
        $report = $this->getReport();
        $format = function ($value, string $type) {
            if ($value === null || $value === '') return '';
            return match ($type) {
                'money' => '€ ' . number_format((float) $value, 2, ',', '.'),
                'percent' => number_format((float) $value, 1, ',', '.') . '%',
                'number' => rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ','),
                default => (string) $value,
            };
        };
        $isNumber = fn ($type) => in_array($type, ['money', 'number', 'percent'], true);
    @endphp

    <x-filament::section>
        {{ $this->form }}
    </x-filament::section>

    {{-- preview, in the chosen language --}}
    <div dir="{{ $report['rtl'] ? 'rtl' : 'ltr' }}" lang="{{ $report['locale'] }}" class="space-y-4" wire:loading.class="opacity-50">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-xl font-bold text-gray-950 dark:text-white">{{ $report['title'] }}</h2>
                <p class="text-sm text-gray-500">{{ $report['period'] }} · {{ count($report['rows']) }} {{ admin_t('rows') }}</p>
            </div>
        </div>

        @if (! empty($report['summary']))
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
                @foreach ($report['summary'] as $label => $value)
                    <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        <div class="text-xs text-gray-500">{{ $label }}</div>
                        <div class="text-lg font-bold text-gray-950 dark:text-white">{{ $value }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            @if (empty($report['rows']))
                <div class="p-10 text-center text-sm text-gray-500">{{ admin_t('No data for this period') }}</div>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-white/5">
                        <tr>
                            @foreach ($report['columns'] as [$label, $type])
                                <th class="whitespace-nowrap px-3 py-2 font-semibold text-gray-700 dark:text-gray-200 {{ $isNumber($type) ? 'text-end' : 'text-start' }}">{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @foreach (array_slice($report['rows'], 0, 500) as $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                @foreach ($report['columns'] as $key => [$label, $type])
                                    <td class="px-3 py-2 {{ $isNumber($type) ? 'whitespace-nowrap text-end tabular-nums' : '' }}">{{ $format($row[$key] ?? null, $type) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    @if (! empty($report['totals']))
                        <tfoot class="bg-gray-100 font-bold dark:bg-white/10">
                            <tr>
                                @foreach ($report['columns'] as $key => [$label, $type])
                                    @php $value = $report['totals'][$key] ?? null; @endphp
                                    <td class="px-3 py-2 {{ $isNumber($type) ? 'whitespace-nowrap text-end tabular-nums' : '' }}">{{ is_string($value) ? $value : $format($value, $type) }}</td>
                                @endforeach
                            </tr>
                        </tfoot>
                    @endif
                </table>
                @if (count($report['rows']) > 500)
                    <p class="p-3 text-xs text-gray-500">{{ admin_t('The preview shows the first 500 rows; the PDF and Excel files contain all rows.') }}</p>
                @endif
            @endif
        </div>
    </div>
</x-filament-panels::page>
