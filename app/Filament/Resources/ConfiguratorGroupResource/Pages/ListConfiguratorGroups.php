<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\Pages;

use App\Filament\Resources\ConfiguratorGroupResource;
use App\Models\ConfiguratorGroup;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;

/**
 * Quote products, shown by default as the steps of each system side by side (as the customer goes
 * through them on that system's quote page); the cards view keeps search and filters.
 */
class ListConfiguratorGroups extends ListRecords
{
    protected static string $resource = ConfiguratorGroupResource::class;

    protected static string $view = 'filament.quote-products.list';

    /** "steps" (per system) or "cards" (the searchable table). */
    #[Url(as: 'view')]
    public string $listLayout = 'steps';

    public function setLayout(string $layout): void
    {
        $this->listLayout = in_array($layout, ['steps', 'cards'], true) ? $layout : 'steps';
    }

    /** Star on a card. */
    public function toggleFavorite(int $id): void
    {
        $group = ConfiguratorGroup::findOrFail($id);
        $group->update(['is_favorite' => ! $group->is_favorite]);
    }

    /**
     * One row per system: its steps in order = the general quote products plus its own ones,
     * then a row with the general ones alone (the quote page without a system).
     *
     * @return Collection<int, array{system: ?Product, label: string, steps: Collection}>
     */
    public function boardRows(): Collection
    {
        $groups = ConfiguratorGroup::with(['products:id', 'options' => fn ($q) => $q->where('is_active', true)])
            ->withCount('priceTiers')
            ->orderBy('step_number')->orderBy('sort_order')
            ->get();
        $general = $groups->filter(fn ($g) => $g->products->isEmpty());

        $rows = Product::orderBy('sort_order')->get()->map(fn (Product $system) => [
            'system' => $system,
            'label' => $system->name ?: $system->slug,
            'steps' => $groups->filter(fn ($g) => $g->products->isEmpty() || $g->products->contains('id', $system->id))->values(),
        ]);

        return $rows->push([
            'system' => null,
            'label' => admin_t('General (all systems)'),
            'steps' => $general->values(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
