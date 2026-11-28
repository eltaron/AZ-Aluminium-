<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\GalleryItem;
use App\Models\Project;

return new class extends Migration
{
    public function up(): void
    {
        if (! class_exists(GalleryItem::class)) {
            return;
        }

        Project::withTrashed()->orderBy('id')->chunkById(50, function ($projects) {
            foreach ($projects as $project) {
                foreach ($project->getMedia('project_photos') as $media) {
                    $title = $media->name ?: $media->file_name ?: 'Project photo';

                    $item = GalleryItem::create([
                        'project_id' => $project->id,
                        'title' => ['en' => $title],
                        'is_active' => true,
                        'is_featured' => false,
                        'show_on_homepage' => (bool) $project->show_on_homepage,
                    ]);

                    $media->move($item, 'gallery_images');
                }
            }
        });
    }

    public function down(): void
    {
        // One-way data migration: existing project photos are converted into
        // gallery items and may be edited afterwards, so rolling back would
        // risk losing real gallery content. Nothing to reverse here.
    }
};
