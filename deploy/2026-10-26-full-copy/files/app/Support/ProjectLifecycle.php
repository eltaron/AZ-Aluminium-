<?php

namespace App\Support;

use App\Models\Project;
use App\Models\ProjectActivity;
use Illuminate\Support\Facades\Auth;

class ProjectLifecycle
{
    public static function stageDefinitions(): array
    {
        return config('project_lifecycle.stages', []);
    }

    public static function stageKeys(): array
    {
        return array_column(self::stageDefinitions(), 'key');
    }

    public static function stageColor(string $key): ?string
    {
        foreach (self::stageDefinitions() as $stage) {
            if ($stage['key'] === $key) {
                return $stage['color'] ?? null;
            }
        }

        return null;
    }

    public static function stageLabelFor(string $key, string $locale): string
    {
        foreach (self::stageDefinitions() as $stage) {
            if ($stage['key'] === $key) {
                return $stage['label'][$locale] ?? $stage['label']['en'] ?? ucwords(str_replace('_', ' ', $key));
            }
        }

        return ucwords(str_replace('_', ' ', $key));
    }

    public static function syncDefaultStages(Project $project): void
    {
        $existing = $project->stages()->pluck('key')->all();

        foreach (self::stageDefinitions() as $index => $stage) {
            if (in_array($stage['key'], $existing, true)) {
                continue;
            }

            $project->stages()->create([
                'key' => $stage['key'],
                'label' => $stage['label'],
                'sort_order' => $index,
                'status' => 'pending',
            ]);
        }
    }

    public static function stageProgress(Project $project): int
    {
        $total = $project->stages()->count();

        if ($total === 0) {
            return 0;
        }

        $completed = $project->stages()->where('status', 'completed')->count();

        return (int) round(($completed / $total) * 100);
    }

    public static function currentStage(Project $project): ?\App\Models\ProjectStage
    {
        return $project->stages()
            ->where('status', 'in_progress')
            ->orderBy('sort_order')
            ->first();
    }

    public static function recalculate(Project $project): void
    {
        $progress = self::stageProgress($project);

        $total = $project->stages()->count();
        $completed = $project->stages()->where('status', 'completed')->count();
        $anyStarted = $project->stages()->whereIn('status', ['in_progress', 'completed'])->exists();

        $status = $project->status;

        if ($total > 0 && $completed === $total) {
            $status = 'completed';
        } elseif ($anyStarted && in_array($status, ['planned', 'scheduled'], true)) {
            $status = 'in_progress';
        }

        if ($project->progress !== $progress || $project->status !== $status) {
            $project->update([
                'progress' => $progress,
                'status' => $status,
            ]);
        }
    }

    public static function logActivity(
        Project $project,
        string $action,
        string $label,
        ?string $description = null,
        ?string $oldValue = null,
        ?string $newValue = null,
        ?int $userId = null
    ): ProjectActivity {
        return ProjectActivity::create([
            'project_id' => $project->id,
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'label' => $label,
            'description' => $description,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'happened_at' => now(),
        ]);
    }

    public static function humanDuration(?float $days): string
    {
        if ($days === null) {
            return '—';
        }

        if ($days < 1) {
            $hours = (int) round($days * 24);
            return $hours . ' ' . ($hours === 1 ? 'hour' : 'hours');
        }

        $value = (int) $days;

        return $value . ' ' . ($value === 1 ? 'day' : 'days');
    }
}
