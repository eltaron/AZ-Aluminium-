@php $first = array_key_first($previews); @endphp
<div x-data="{ locale: @js($first) }" class="space-y-3">
    <div class="flex flex-wrap gap-2">
        @foreach($previews as $locale => $preview)
            <button type="button" x-on:click="locale = @js($locale)"
                class="rounded-lg px-3 py-1 text-sm font-semibold ring-1 transition"
                x-bind:class="locale === @js($locale) ? 'bg-primary-600 text-white ring-primary-600' : 'bg-white text-gray-700 ring-gray-300 dark:bg-gray-800 dark:text-gray-200 dark:ring-gray-600'">
                {{ strtoupper($locale) }}
            </button>
        @endforeach
    </div>
    @foreach($previews as $locale => $preview)
        <div x-show="locale === @js($locale)" @if($locale !== $first) x-cloak @endif class="space-y-2">
            <div class="rounded-lg bg-gray-50 px-3 py-2 text-sm dark:bg-gray-800">
                <span class="text-gray-500">{{ admin_t('Subject') }}:</span>
                <span class="font-semibold" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">{{ $preview['subject'] }}</span>
            </div>
            <iframe srcdoc="{{ $preview['html'] }}" class="w-full rounded-lg border border-gray-200 dark:border-gray-700" style="height: 70vh; background: #fff;" loading="lazy"></iframe>
        </div>
    @endforeach
    <p class="text-xs text-gray-500">{{ admin_t('The preview uses example data. Real emails use the details of the customer, quote or order.') }}</p>
</div>
