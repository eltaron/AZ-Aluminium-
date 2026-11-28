@extends('layouts.auth')

@section('title', 'Customer Login | AZ Aluminium Portal')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-brand-panel">
            <div class="panel-content">
                <h2 class="fw-bold mb-3">{{ __('frontend.customer.auth_login_brand_title') }}</h2>
                <p class="opacity-75 lh-lg mb-5" style="max-width: 350px">
                    {{ __('frontend.customer.auth_login_brand_desc') }}
                </p>

                <div class="brand-badge shadow-sm">
                    <i class="fa-solid fa-circle-check text-warning fs-4"></i>
                    <span class="small fw-bold">{{ __('frontend.customer.auth_login_brand_badge') }}</span>
                </div>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="form-header mb-4">
                <h3 class="fw-bold m-0">{{ __('frontend.customer.auth_login_form_title') }}</h3>
                <p class="text-muted small">
                    {{ __('frontend.customer.auth_login_form_desc') }}
                </p>
            </div>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group-custom">
                    <label>{{ __('frontend.auth.professional_email') }}</label>
                    <input type="email" name="email" class="input-custom @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ old('email') }}" required autofocus />
                    @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <div class="form-group-custom">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="mb-0">{{ __('frontend.auth.password') }}</label>
                        <a href="{{ route('forgot-password') }}" class="small text-danger text-decoration-none fw-bold" style="font-size: 11px">{{ __('frontend.auth.forgot_password') }}</a>
                    </div>
                    <input type="password" name="password" class="input-custom @error('password') is-invalid @enderror" placeholder="••••••••" required />
                    @error('password') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <button type="submit" class="btn-cta-main w-100 py-3 mb-4 border-0">
                    {{ __('frontend.customer.auth_login_button') }}
                </button>

                <div class="mt-5 text-center">
                    <p class="small text-muted mb-2">
                        {{ __('frontend.auth.no_account') }}
                        <a href="{{ route('register') }}" class="text-az-blue fw-bold text-decoration-none ms-1">{{ __('frontend.auth.register_link') }}</a>
                    </p>
                    <a href="{{ route('home') }}" class="text-az-blue text-decoration-none fw-bold small">
                        {{ __('frontend.auth.continue_as_guest') }} <i class="fas fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection