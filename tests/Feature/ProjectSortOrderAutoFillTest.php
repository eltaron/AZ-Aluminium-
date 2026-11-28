<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class ProjectSortOrderAutoFillTest extends TestCase
{
    use RefreshDatabase;

    private function createProject(): Project
    {
        App::setLocale('nl');

        $customer = Customer::create([
            'company_name' => 'Glass Co',
            'contact_name' => 'John',
            'email' => 'glass@example.com',
            'status' => 'active',
        ]);

        return Project::create([
            'name' => 'Glass Facade',
            'status' => 'in_progress',
            'customer_id' => $customer->id,
        ]);
    }

    public function test_milestone_auto_fills_sort_order_when_null(): void
    {
        $project = $this->createProject();

        $first = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'First',
        ]);

        $second = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'Second',
        ]);

        $this->assertSame(1, $first->sort_order);
        $this->assertSame(2, $second->sort_order);

        $explicit = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => 'Manual',
            'sort_order' => 10,
        ]);

        $this->assertSame(10, $explicit->sort_order);
    }

    public function test_gallery_item_auto_fills_sort_order_when_null(): void
    {
        $project = $this->createProject();

        $first = GalleryItem::create([
            'project_id' => $project->id,
            'title' => 'Photo A',
            'is_featured' => false,
            'is_active' => true,
        ]);

        $second = GalleryItem::create([
            'project_id' => $project->id,
            'title' => 'Photo B',
            'is_featured' => false,
            'is_active' => true,
        ]);

        $this->assertSame(1, $first->sort_order);
        $this->assertSame(2, $second->sort_order);

        $explicit = GalleryItem::create([
            'project_id' => $project->id,
            'title' => 'Manual',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 10,
        ]);

        $this->assertSame(10, $explicit->sort_order);
    }
}