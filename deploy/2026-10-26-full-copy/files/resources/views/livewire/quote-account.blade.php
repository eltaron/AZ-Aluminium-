<div class="quote-account-wrapper" style="max-width:560px;margin:60px auto 80px;padding:0 20px;">

    {{-- Success Check --}}
    <div style="text-align:center;margin-bottom:28px;">
        <div style="width:88px;height:88px;border-radius:50%;background:#dcfce7;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <h1 style="color:#0f172a;font-size:26px;font-weight:800;margin:0 0 8px;font-family:Poppins,sans-serif;">
            {{ __('frontend.quote_account.title') }}
        </h1>
        <p style="color:#64748b;font-size:14px;margin:0;line-height:1.6;">
            {{ __('frontend.quote_account.subtitle') }}
        </p>
    </div>

    {{-- Quote reference strip --}}
    @if ($quote)
    <div style="display:flex;justify-content:center;margin-bottom:24px;">
        <span style="display:inline-flex;align-items:center;gap:8px;background:#f1f5f9;border:1px solid #e2e8f0;color:#334155;font-size:13px;font-weight:600;padding:8px 18px;border-radius:50px;">
            <i class="fa-solid fa-file-lines" style="color:var(--primary-blue);"></i>
            {{ __('frontend.quote_account.your_reference') }} <strong>{{ $quote->quote_number }}</strong>
        </span>
    </div>
    @endif

    {{-- Account card --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px;">
        @if ($accountHasUser)
            {{-- Existing account: ask for password --}}
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:52px;height:52px;border-radius:12px;background:#eff6ff;color:var(--primary-blue);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:22px;">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h2 style="color:#0f172a;font-size:18px;font-weight:700;margin:0 0 6px;">{{ __('frontend.quote_account.login_title') }}</h2>
                <p style="color:#64748b;font-size:13px;margin:0;">{{ __('frontend.quote_account.login_desc') }}</p>
            </div>

            <form wire:submit="accountLogin">
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">{{ __('frontend.quote_account.email_label') }}</label>
                    <input type="email" wire:model="email" wire:change="checkAccountEmail" style="width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;background:#fff;color:#334155;outline:none;">
                    @error('email') <span style="display:block;color:#dc2626;font-size:12px;margin-top:6px;">{{ $message }}</span> @enderror
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">{{ __('frontend.quote_account.password_label') }}</label>
                    <input type="password" wire:model="accountPassword" placeholder="••••••••" style="width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;outline:none;">
                    @error('accountPassword') <span style="display:block;color:#dc2626;font-size:12px;margin-top:6px;">{{ $message }}</span> @enderror
                </div>
                <a href="{{ route('forgot-password') }}" style="display:inline-block;font-size:13px;color:var(--primary-blue);text-decoration:none;margin-bottom:18px;">{{ __('frontend.quote_account.forgot_password') }}</a>
                <button type="submit" style="width:100%;background:var(--primary-blue);color:#fff;border:none;padding:13px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fa-solid fa-right-to-bracket"></i> {{ __('frontend.quote_account.login_button') }}
                </button>
            </form>
        @else
            {{-- No account yet: create one --}}
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:52px;height:52px;border-radius:12px;background:#eff6ff;color:var(--primary-blue);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:22px;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h2 style="color:#0f172a;font-size:18px;font-weight:700;margin:0 0 6px;">{{ __('frontend.quote_account.register_title') }}</h2>
                <p style="color:#64748b;font-size:13px;margin:0;">{{ __('frontend.quote_account.register_desc') }}</p>
            </div>

            <form wire:submit="accountRegister">
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">{{ __('frontend.quote_account.email_label') }}</label>
                    <input type="email" wire:model="email" wire:change="checkAccountEmail" style="width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;background:#fff;color:#334155;outline:none;">
                    @error('email') <span style="display:block;color:#dc2626;font-size:12px;margin-top:6px;">{{ $message }}</span> @enderror
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">{{ __('frontend.quote_account.password_label') }}</label>
                    <input type="password" wire:model="accountPassword" placeholder="••••••••" style="width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;outline:none;">
                    @error('accountPassword') <span style="display:block;color:#dc2626;font-size:12px;margin-top:6px;">{{ $message }}</span> @enderror
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">{{ __('frontend.quote_account.confirm_password') }}</label>
                    <input type="password" wire:model="accountPasswordConfirmation" placeholder="••••••••" style="width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;outline:none;">
                    @error('accountPasswordConfirmation') <span style="display:block;color:#dc2626;font-size:12px;margin-top:6px;">{{ $message }}</span> @enderror
                </div>
                <button type="submit" style="width:100%;background:var(--primary-blue);color:#fff;border:none;padding:13px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fa-solid fa-user-plus"></i> {{ __('frontend.quote_account.register_button') }}
                </button>
            </form>
        @endif
    </div>

    {{-- Note --}}
    <p style="text-align:center;color:#94a3b8;font-size:12px;margin:20px 0 0;">
        <i class="fa-solid fa-shield-halved me-1"></i>{{ __('frontend.quote_account.privacy_note') }}
    </p>
</div>