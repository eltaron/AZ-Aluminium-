<?php

namespace App\Notifications\Concerns;

trait BuildsFilamentPayload
{
    /**
     * Filament's database notification bell only lists rows whose
     * `data->format` is "filament", and renders the "title"/"body" keys.
     * Merge those keys into a normal Laravel notification payload so the
     * same notification works in the admin panel, the customer portal and
     * the technician portal.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function filamentDatabasePayload(array $data): array
    {
        return array_merge($data, [
            'format' => 'filament',
            'title' => $data['title'] ?? 'Notification',
            'body' => $data['body'] ?? $data['message'] ?? '',
            'icon' => $data['icon'] ?? 'heroicon-o-bell',
            'iconColor' => $data['iconColor'] ?? 'primary',
            'color' => $data['color'] ?? null,
            'duration' => $data['duration'] ?? null,
            'actions' => $data['actions'] ?? [],
        ]);
    }
}
