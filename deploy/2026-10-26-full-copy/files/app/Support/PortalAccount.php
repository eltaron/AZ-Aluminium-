<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/** Login accounts for the vendor and technician portals, created from the admin. */
class PortalAccount
{
    public static function find(?string $email): ?User
    {
        return filled($email) ? User::where('email', $email)->first() : null;
    }

    /**
     * Give the e-mail a login with the role (an existing user only gets the role).
     * With $password empty a random one is set and a "set your password" link is e-mailed.
     *
     * @return array{0: User, 1: bool} the user and whether it was created
     */
    public static function ensure(string $email, string $name, string $role, ?string $phone = null, ?string $password = null): array
    {
        Role::findOrCreate($role, 'web');

        $user = static::find($email);
        $created = ! $user;
        if ($created) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => filled($password) ? $password : Str::random(32),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
        $user->assignRole($role);

        if ($created && blank($password)) {
            static::sendPasswordLink($user);
        }

        return [$user, $created];
    }

    public static function sendPasswordLink(User $user): bool
    {
        try {
            return Password::broker()->sendResetLink(['email' => $user->email]) === Password::RESET_LINK_SENT;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
