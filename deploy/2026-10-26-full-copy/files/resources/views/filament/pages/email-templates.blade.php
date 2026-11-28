<x-filament-panels::page>
    <div x-data="{ tab: 'templates' }" class="space-y-6">
        <x-filament::tabs>
            <x-filament::tabs.item icon="heroicon-o-envelope" alpine-active="tab === 'templates'" x-on:click="tab = 'templates'">
                {{ admin_t('Emails') }}
            </x-filament::tabs.item>
            <x-filament::tabs.item icon="heroicon-o-paint-brush" alpine-active="tab === 'branding'" x-on:click="tab = 'branding'">
                {{ admin_t('Branding & sender') }}
            </x-filament::tabs.item>
        </x-filament::tabs>

        <div x-show="tab === 'templates'" class="space-y-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ admin_t('Every email the website sends is listed here. Click an email to change its subject, text and button in each language.') }}
            </p>
            {{ $this->table }}
        </div>

        <div x-show="tab === 'branding'" x-cloak>
            <x-filament-panels::form wire:submit="save">
                {{ $this->form }}
                <div class="fi-form-actions">
                    <x-filament::button type="submit">
                        {{ __('admin.settings.save') }}
                    </x-filament::button>
                </div>
            </x-filament-panels::form>
        </div>
    </div>
</x-filament-panels::page>
