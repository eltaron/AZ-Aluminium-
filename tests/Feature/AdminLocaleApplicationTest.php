<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class AdminLocaleApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUserAndCustomer(): array
    {
        config(['app.env' => 'local']);

        $user = User::factory()->admin()->create();
        $customer = Customer::create([
            'company_name' => 'Locale Co',
            'contact_name' => 'Jane',
            'email' => 'locale@example.com',
            'status' => 'active',
        ]);

        return [$user, $customer];
    }

    public function test_admin_applies_arabic_locale_rtl_and_translated_content(): void
    {
        [$user, $customer] = $this->makeUserAndCustomer();

        Project::create([
            'name' => ['en' => 'ENPROJ', 'ar' => 'ARPROJ'],
            'status' => 'active',
            'customer_id' => $customer->id,
        ]);

        $this->actingAs($user);

        $response = $this->withSession(['locale' => 'ar'])->get('/admin/projects');

        $response->assertOk();
        $this->assertSame('ar', app()->getLocale());
        $response->assertSee('setAttribute("dir", "rtl")', false);
        $response->assertSee('direction: rtl', false);
        $response->assertSee(Lang::get('admin.resources.projects.plural', [], 'ar'));
        $response->assertSee('ARPROJ');
        $response->assertDontSee('ENPROJ');
    }

    public function test_admin_falls_back_to_english_locale(): void
    {
        [$user, $customer] = $this->makeUserAndCustomer();

        Project::create([
            'name' => ['en' => 'ENPROJ', 'ar' => 'ARPROJ'],
            'status' => 'active',
            'customer_id' => $customer->id,
        ]);

        $this->actingAs($user);

        $response = $this->withSession(['locale' => 'en'])->get('/admin/projects');

        $response->assertOk();
        $this->assertSame('en', app()->getLocale());
        $response->assertDontSee('direction: rtl', false);
        $response->assertSee('ENPROJ');
        $response->assertDontSee('ARPROJ');
    }

    public function test_admin_applies_turkish_locale_from_session(): void
    {
        [$user] = $this->makeUserAndCustomer();

        $this->actingAs($user);

        $this->withSession(['locale' => 'tr'])->get('/admin/projects')->assertOk();

        $this->assertSame('tr', app()->getLocale());
    }
}
