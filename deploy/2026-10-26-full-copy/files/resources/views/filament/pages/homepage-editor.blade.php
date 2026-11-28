<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-white px-4 py-3 text-sm shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <span class="text-gray-600 dark:text-gray-300">{{ admin_t('Change the texts in every language and the pictures, then save. The homepage updates immediately.') }}</span>
        <x-filament::button tag="a" href="{{ route('home') }}" target="_blank" color="gray" icon="heroicon-o-arrow-top-right-on-square" size="sm">
            {{ admin_t('View homepage') }}
        </x-filament::button>
    </div>

    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <div class="fi-form-actions">
            <x-filament::button type="submit" icon="heroicon-o-check">
                {{ __('admin.actions.save') }}
            </x-filament::button>
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>
