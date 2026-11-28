<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'customer', 'guard_name' => 'web']);
        Role::create(['name' => 'vendor', 'guard_name' => 'web']);
    }

    private function mockGoogleProvider(?\Laravel\Socialite\Contracts\Provider $provider): void
    {
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    private function googleUser(array $overrides = []): SocialUser
    {
        $googleUser = new SocialUser();
        $googleUser->map(array_merge([
            'id' => 'google-id-12345',
            'name' => 'Google Test User',
            'email' => 'google.user@example.com',
            'avatar' => 'https://lh3.googleusercontent.com/avatar',
        ], $overrides));
        $googleUser->setToken('fake-access-token');
        return $googleUser;
    }

    public function test_login_page_renders_with_google_button(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('google.redirect'));
    }

    public function test_register_page_renders_with_google_button(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('google.redirect'));
    }

    public function test_google_redirect_sends_user_to_google(): void
    {
        $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
        $provider->shouldReceive('redirect')->once()
            ->andReturn(redirect()->away('https://accounts.google.com/o/oauth2/v2/auth'));

        $this->mockGoogleProvider($provider);

        $this->get(route('google.redirect'))
            ->assertRedirect('https://accounts.google.com/o/oauth2/v2/auth');
    }

    public function test_google_callback_creates_user_customer_role_and_logs_in(): void
    {
        $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($this->googleUser());
        $this->mockGoogleProvider($provider);

        $this->get(route('google.callback'))
            ->assertRedirect(route('customer.dashboard'))
            ->assertSessionHas('success', __('frontend.messages.welcome'));

        $user = User::where('email', 'google.user@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('google', $user->provider);
        $this->assertSame('google-id-12345', $user->provider_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasRole('customer'));

        $customer = Customer::where('email', 'google.user@example.com')->first();
        $this->assertNotNull($customer);
        $this->assertSame('active', $customer->status);

        $this->assertAuthenticatedAs($user);
        $this->assertSame($customer->id, session('customer_id'));
    }

    public function test_google_callback_links_existing_user_by_email(): void
    {
        $email = 'existing@example.com';
        $user = User::create(['name' => 'Existing User', 'email' => $email, 'password' => 'old-secret-123']);
        $user->assignRole('customer');
        Customer::create(['contact_name' => 'Existing User', 'email' => $email, 'status' => 'active']);

        $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
        $provider->shouldReceive('user')->once()
            ->andReturn($this->googleUser(['id' => 'google-id-999', 'email' => $email, 'name' => 'Existing User']));
        $this->mockGoogleProvider($provider);

        $this->get(route('google.callback'))
            ->assertRedirect(route('customer.dashboard'));

        $this->assertCount(1, User::where('email', $email)->get());

        $user->refresh();
        $this->assertSame('google', $user->provider);
        $this->assertSame('google-id-999', $user->provider_id);
        $this->assertAuthenticatedAs($user);
        $this->assertSame(Customer::where('email', $email)->first()->id, session('customer_id'));
    }

    public function test_google_callback_finds_returning_google_user_by_provider_id(): void
    {
        $email = 'returning@example.com';
        $user = User::create([
            'name' => 'Returning User',
            'email' => $email,
            'password' => 'old-secret-123',
            'provider' => 'google',
            'provider_id' => 'google-id-777',
        ]);
        $user->assignRole('customer');
        Customer::create(['contact_name' => 'Returning User', 'email' => $email, 'status' => 'active']);

        $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
        $provider->shouldReceive('user')->once()
            ->andReturn($this->googleUser(['id' => 'google-id-777', 'email' => $email]));
        $this->mockGoogleProvider($provider);

        $this->get(route('google.callback'))
            ->assertRedirect(route('customer.dashboard'));

        $this->assertCount(1, User::where('email', $email)->get());
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_callback_existing_user_without_customer_still_redirects(): void
    {
        $email = 'staff@example.com';
        Role::create(['name' => 'staff', 'guard_name' => 'web']);
        $user = User::create(['name' => 'Staff User', 'email' => $email, 'password' => 'old-secret-123']);
        $user->assignRole('staff');

        $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
        $provider->shouldReceive('user')->once()
            ->andReturn($this->googleUser(['id' => 'google-id-555', 'email' => $email]));
        $this->mockGoogleProvider($provider);

        $this->get(route('google.callback'))
            ->assertRedirect(route('customer.dashboard'));

        $user->refresh();
        $this->assertSame('google-id-555', $user->provider_id);
    }
}