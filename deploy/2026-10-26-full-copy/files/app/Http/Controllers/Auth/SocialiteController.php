<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', __('frontend.messages.unable_to_authenticate_with_google_plea'));
        }

        $user = User::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $googleUser->getEmail())->first();
        }

        if ($user) {
            $user->update([
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        } else {
            $password = Hash::make(Str::random(16));
            $user = User::create([
                'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Google User',
                'email' => $googleUser->getEmail(),
                'password' => $password,
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);

            $this->createCustomerAccount($user);
        }

        return $this->completeLogin($user);
    }

    public function appleRedirect()
    {
        return Socialite::driver('apple')->redirect();
    }

    public function appleCallback(Request $request)
    {
        try {
            $appleUser = Socialite::driver('apple')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', __('frontend.messages.unable_to_authenticate_with_apple_pleas'));
        }

        $name = null;
        if ($request->filled('user')) {
            $userData = json_decode($request->input('user'), true);
            $firstName = $userData['name']['firstName'] ?? '';
            $lastName = $userData['name']['lastName'] ?? '';
            $name = trim($firstName . ' ' . $lastName) ?: null;
        }

        $user = User::where('provider', 'apple')
            ->where('provider_id', $appleUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $appleUser->getEmail())->first();
        }

        if ($user) {
            $user->update([
                'provider' => 'apple',
                'provider_id' => $appleUser->getId(),
            ]);

            if ($name && !$user->name) {
                $user->update(['name' => $name]);
            }
        } else {
            if (!$appleUser->getEmail()) {
                return redirect()->route('login')->with('error', __('frontend.messages.apple_did_not_return_an_email_address_p'));
            }

            $password = Hash::make(Str::random(16));
            $user = User::create([
                'name' => $name ?: 'Apple User',
                'email' => $appleUser->getEmail(),
                'password' => $password,
                'provider' => 'apple',
                'provider_id' => $appleUser->getId(),
                'email_verified_at' => now(),
            ]);

            $this->createCustomerAccount($user);
        }

        return $this->completeLogin($user);
    }

    protected function createCustomerAccount(User $user)
    {
        $customer = Customer::create([
            'contact_name' => $user->name,
            'email' => $user->email,
            'status' => 'active',
            'language' => app()->getLocale(),
        ]);
        \App\Models\CustomerEvent::record('registered', $customer);

        $user->assignRole('customer');
    }

    protected function completeLogin(User $user)
    {
        Auth::login($user, true);

        $customer = Customer::where('email', $user->email)->first();
        if ($customer) session(['customer_id' => $customer->id]);

        $supplier = Supplier::where('email', $user->email)->first();
        if ($supplier) session(['supplier_id' => $supplier->id]);

        if ($user->hasRole('technician')) return redirect()->route('technician.dashboard');
        if ($user->hasRole('vendor')) return redirect()->route('vendor.dashboard');

        return redirect()->route('customer.dashboard')->with('success', __('frontend.messages.welcome'));
    }
}
