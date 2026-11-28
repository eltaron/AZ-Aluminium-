@extends('layouts.auth')

@section('title', 'New Password | AZ Aluminium Portal')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-brand-panel">
            <div class="panel-content">
                <h2 class="fw-bold mb-3">{{ __('frontend.auth.reset_brand_title') }}</h2>
                <p class="opacity-75 lh-lg mb-5" style="max-width: 350px">
                    {{ __('frontend.auth.reset_brand_desc') }}
                </p>

                <div class="brand-badge shadow-sm">
                    <i class="fa-solid fa-lock text-warning fs-4"></i>
                    <span class="small fw-bold">{{ __('frontend.auth.reset_brand_badge') }}</span>
                </div>
            </div>
        </div>

        <div class="auth-form-panel d-flex flex-column justify-content-center">
            <div class="mb-5">
                <a href="{{ route('login') }}" class="text-muted text-decoration-none small">
                    <i class="fas fa-arrow-left me-2"></i> {{ __('frontend.auth.back_to_login') }}
                </a>
            </div>

            <div class="form-header mb-4 text-center text-lg-start">
                <h3 class="fw-bold m-0">{{ __('frontend.auth.reset_form_title') }}</h3>
                <p class="text-muted small mt-2">
                    {{ __('frontend.auth.reset_form_desc') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token ?? '' }}" />

                <div class="form-group-custom">
                    <label>{{ __('frontend.auth.email') }}</label>
                    <input type="email" name="email" class="input-custom shadow-none @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ $email ?? old('email') }}" required autofocus />
                    @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <div class="form-group-custom">
                    <label>{{ __('frontend.auth.new_password') }}</label>
                    <input type="password" name="password" class="input-custom shadow-none @error('password') is-invalid @enderror" placeholder="••••••••" required />
                    @error('password') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <div class="form-group-custom">
                    <label>{{ __('frontend.auth.confirm_new_password') }}</label>
                    <input type="password" name="password_confirmation" class="input-custom shadow-none" placeholder="••••••••" required />
                </div>

                <button type="submit" class="btn-cta-main w-100 py-3 mb-4 border-0 mt-3">
                    {{ __('frontend.auth.reset_button') }}
                </button>

                <div class="mt-5 text-center border-top pt-4">
                    <p class="small text-muted mb-0">
                        {{ __('frontend.auth.still_trouble') }}
                        <a href="{{ route('contact') }}" class="text-az-blue fw-bold text-decoration-none ms-1 border-bottom">{{ __('frontend.auth.contact_support') }}</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
