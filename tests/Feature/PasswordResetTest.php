<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Reset User',
            'email' => 'reset.user@example.com',
            'password' => 'old-secret-123',
        ], $overrides));
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get(route('forgot-password'))
            ->assertOk()
            ->assertSee('email');
    }

    public function test_send_reset_link_for_existing_email_returns_success_and_sends_notification(): void
    {
        Notification::fake();
        $user = $this->createUser();

        $this->from(route('forgot-password'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('forgot-password'))
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_send_reset_link_for_unknown_email_returns_error_and_sends_nothing(): void
    {
        Notification::fake();

        $this->from(route('forgot-password'))
            ->post(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertRedirect(route('forgot-password'))
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_send_reset_link_requires_valid_email(): void
    {
        $this->from(route('forgot-password'))
            ->post(route('password.email'), ['email' => 'not-an-email'])
            ->assertRedirect(route('forgot-password'))
            ->assertSessionHasErrors('email');
    }

    public function test_reset_password_page_renders_with_token(): void
    {
        $this->get(route('password.reset', 'fake-token'))
            ->assertOk()
            ->assertSee('fake-token', false);
    }

    public function test_reset_password_updates_password_and_redirects_to_login(): void
    {
        $user = $this->createUser();
        $token = Password::createToken($user);

        $this->from(route('password.reset', $token))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'new-secret-456',
                'password_confirmation' => 'new-secret-456',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-secret-456', $user->fresh()->password));
        $this->assertFalse(Hash::check('old-secret-123', $user->fresh()->password));
    }

    public function test_reset_password_fails_on_invalid_token(): void
    {
        $user = $this->createUser();

        $this->from(route('password.reset', 'wrong-token'))
            ->post(route('password.update'), [
                'token' => 'wrong-token',
                'email' => $user->email,
                'password' => 'new-secret-456',
                'password_confirmation' => 'new-secret-456',
            ])
            ->assertRedirect(route('password.reset', 'wrong-token'))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-secret-123', $user->fresh()->password));
    }
}