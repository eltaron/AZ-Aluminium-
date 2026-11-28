<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_project_detail_route_exists(): void
    {
        $this->assertArrayHasKey('customer.project-detail', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_customer_upload_photo_route_exists(): void
    {
        $this->assertArrayHasKey('customer.project.upload-photo', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_customer_quotes_route_exists(): void
    {
        $this->assertArrayHasKey('customer.quotes', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_customer_quotes_accept_route_exists(): void
    {
        $this->assertArrayHasKey('customer.quotes.accept', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_customer_quotes_reject_route_exists(): void
    {
        $this->assertArrayHasKey('customer.quotes.reject', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_upload_photo_route_generates_correct_url(): void
    {
        $url = route('customer.project.upload-photo', ['project' => 42]);
        $this->assertStringContainsString('/customer/projects/42/photos', $url);
    }

    public function test_project_detail_route_generates_correct_url(): void
    {
        $url = route('customer.project-detail', ['id' => 15]);
        $this->assertStringContainsString('/customer/projects/15', $url);
    }

    public function test_customer_avatar_route_exists(): void
    {
        $this->assertArrayHasKey('customer.profile.avatar', app('router')->getRoutes()->getRoutesByName());
    }

    public function test_customer_avatar_route_generates_correct_url(): void
    {
        $url = route('customer.profile.avatar');
        $this->assertStringContainsString('/customer/profile/avatar', $url);
    }

    public function test_customer_profile_page_renders_avatar_actions(): void
    {
        $customer = \App\Models\Customer::create([
            'email' => 'avatar-test@example.com',
            'contact_name' => 'Test User',
            'status' => 'lead',
            'lifecycle_stage' => 'lead',
        ]);
        session()->put('customer_id', $customer->id);

        $this->get(route('customer.profile'))
            ->assertStatus(200)
            ->assertSee('btnChangePhoto', false)
            ->assertSee('btnViewPublic', false)
            ->assertSee('avatarInput', false);
    }

    public function test_customer_avatar_upload_stores_image(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $customer = \App\Models\Customer::create([
            'email' => 'avatar-upload@example.com',
            'contact_name' => 'Test User',
            'status' => 'lead',
            'lifecycle_stage' => 'lead',
        ]);
        session()->put('customer_id', $customer->id);

        $file = \Illuminate\Http\UploadedFile::fake()->image('avatar.jpg', 100, 100);

        $this->post(route('customer.profile.avatar'), ['avatar' => $file])
            ->assertOk()
            ->assertJson(['success' => true]);

        $customer->refresh();
        $this->assertNotNull($customer->avatar);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($customer->avatar);
    }

    public function test_customer_login_route_and_page_exist(): void
    {
        $this->assertArrayHasKey('customer.login', app('router')->getRoutes()->getRoutesByName());
        $this->get(route('customer.login'))->assertOk();
    }

    public function test_customer_login_page_renders_customer_branding(): void
    {
        $this->get(route('customer.login'))
            ->assertOk()
            ->assertSee('Customer Login | AZ Aluminium Portal')
            ->assertSee('auth-brand-panel')
            ->assertSee(route('login.post'));
    }
}
