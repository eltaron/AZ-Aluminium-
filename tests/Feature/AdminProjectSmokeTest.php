<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectStage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_project_pages_render_with_translations(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->admin()->create();

        $customer = Customer::create([
            'company_name' => 'Smoke Co',
            'contact_name' => 'John',
            'email' => 'smoke@example.com',
            'status' => 'active',
        ]);

        $project = Project::create([
            'name' => ['en' => 'Smoke Project', 'ar' => 'مشروع'],
            'status' => 'active',
            'customer_id' => $customer->id,
            'show_on_homepage' => true,
        ]);

        ProjectStage::create([
            'project_id' => $project->id,
            'label' => ['en' => 'Stage EN', 'ar' => 'مرحلة'],
            'description' => ['en' => 'Stage description'],
            'status' => 'pending',
        ]);

        ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => ['en' => 'Milestone EN', 'ar' => 'معلم'],
            'description' => ['en' => 'Milestone description'],
            'status' => 'pending',
        ]);

        GalleryItem::create([
            'project_id' => $project->id,
            'title' => ['en' => 'Photo EN'],
            'is_active' => true,
            'show_on_homepage' => true,
        ]);

        $this->actingAs($user);

        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/projects/create')->assertOk();
        $this->get('/admin/projects/' . $project->id . '/edit')->assertOk();
    }

    public function test_public_pages_only_expose_flagged_projects(): void
    {
        $customer = Customer::create([
            'company_name' => 'Public Co',
            'contact_name' => 'Jane',
            'email' => 'public@example.com',
            'status' => 'active',
        ]);

        $public = Project::create([
            'name' => ['en' => 'Public Project'],
            'status' => 'completed',
            'customer_id' => $customer->id,
            'show_on_homepage' => true,
        ]);

        $hidden = Project::create([
            'name' => ['en' => 'Hidden Project'],
            'status' => 'completed',
            'customer_id' => $customer->id,
            'show_on_homepage' => false,
        ]);

        $this->get('/projects')->assertOk()->assertSee('Public Project')->assertDontSee('Hidden Project');
        $this->get('/projects/' . $public->id)->assertOk()->assertSee('Public Project');
        $this->get('/projects/' . $hidden->id)->assertNotFound();
    }
}
