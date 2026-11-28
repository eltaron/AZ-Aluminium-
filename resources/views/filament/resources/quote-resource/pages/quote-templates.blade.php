<x-filament-panels::page>
    <x-filament-panels::form wire:submit="preview">
        {{ $this->form }}

        <div class="flex gap-4">
            <x-filament::button type="submit">
                {{ __('admin.quotes.preview') }}
            </x-filament::button>

            <x-filament::button color="gray" wire:click="setAsDefault">
                {{ __('admin.quotes.set_as_default') }}
            </x-filament::button>
        </div>
    </x-filament-panels::form>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-template-preview', ({ url }) => {
                window.open(url, '_blank');
            });
        });
    </script>
</x-filament-panels::page>
