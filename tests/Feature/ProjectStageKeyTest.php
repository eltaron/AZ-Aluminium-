<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectStage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class ProjectStageKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_stage_auto_generates_unique_key_when_created_from_form(): void
    {
        App::setLocale('nl');

        $customer = Customer::create([
            'company_name' => 'Glass Co',
            'contact_name' => 'John',
            'email' => 'glass@example.com',
            'status' => 'active',
        ]);

        $project = Project::create([
            'name' => 'Glass Facade',
            'status' => 'in_progress',
            'customer_id' => $customer->id,
        ]);

        $stage = ProjectStage::create([
            'project_id' => $project->id,
            'label' => 'sddss',
            'description' => 'sdssd',
            'status' => 'pending',
        ]);

        $this->assertSame('sddss', $stage->key);

        $duplicate = ProjectStage::create([
            'project_id' => $project->id,
            'label' => 'sddss',
            'status' => 'pending',
        ]);

        $this->assertSame('sddss_2', $duplicate->key);
    }

    public function test_stage_auto_fills_sort_order_when_null(): void
    {
        App::setLocale('nl');

        $customer = Customer::create([
            'company_name' => 'Glass Co',
            'contact_name' => 'John',
            'email' => 'glass@example.com',
            'status' => 'active',
        ]);

        $project = Project::create([
            'name' => 'Glass Facade',
            'status' => 'in_progress',
            'customer_id' => $customer->id,
        ]);

        $first = ProjectStage::create([
            'project_id' => $project->id,
            'label' => 'Foundation',
            'status' => 'pending',
        ]);

        $second = ProjectStage::create([
            'project_id' => $project->id,
            'label' => 'Framing',
            'status' => 'pending',
        ]);

        $this->assertSame(1, $first->sort_order);
        $this->assertSame(2, $second->sort_order);

        $explicit = ProjectStage::create([
            'project_id' => $project->id,
            'label' => 'Manual',
            'status' => 'pending',
            'sort_order' => 10,
        ]);

        $this->assertSame(10, $explicit->sort_order);
    }
}