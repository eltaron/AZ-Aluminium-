<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use App\Support\ProjectLifecycle;
use Filament\Actions;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Carbon;

class TrackingReport extends Page
{
    use InteractsWithRecord;

    protected static string $resource = ProjectResource::class;

    protected static string $view = 'filament.resources.project-resource.pages.tracking-report';

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        $name = $this->record->name;

        return 'Tracking Report' . ($name ? ' — ' . $name : '');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label(admin_t('Back to project'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => ProjectResource::getUrl('edit', ['record' => $this->record])),
        ];
    }

    public function project(): Project
    {
        return $this->record;
    }

    public function stages()
    {
        return $this->record->stages()->orderBy('sort_order')->get();
    }

    public function activities()
    {
        return $this->record->activities()->with('user')->orderByDesc('happened_at')->get();
    }

    public function currentStage()
    {
        return ProjectLifecycle::currentStage($this->record);
    }

    public function totalDays(): float
    {
        $started = $this->record->stages()->whereNotNull('started_at')->min('started_at');

        if (!$started) {
            return 0;
        }

        $completed = $this->record->stages()->whereNotNull('completed_at')->max('completed_at');

        $end = $completed ?? now();

        return round(max(0, Carbon::parse($end)->diffInDays(Carbon::parse($started))), 1);
    }

    public function stageStats(): array
    {
        $total = $this->record->stages()->count();
        $completed = $this->record->stages()->where('status', 'completed')->count();
        $skipped = $this->record->stages()->where('status', 'skipped')->count();
        $active = $this->record->stages()->where('status', 'in_progress')->count();

        return compact('total', 'completed', 'skipped', 'active');
    }
}
