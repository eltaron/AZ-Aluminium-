<div class="flex items-center justify-end gap-3">
    <x-filament::button
        tag="a"
        href="{{ \App\Filament\Resources\FormDefinitionResource::getUrl('index') }}"
        color="gray"
    >
        Cancel
    </x-filament::button>

    <x-filament::button
        type="submit"
        color="primary"
        size="lg"
    >
        {{ __('admin.form_fields.add_wizard') }}
    </x-filament::button>
</div>
