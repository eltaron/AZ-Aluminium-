@extends('layouts.auth')

@section('title', 'Reset Password | AZ Aluminium Portal')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-brand-panel">
            <div class="panel-content">
                <h2 class="fw-bold mb-3">{{ __('frontend.auth.forgot_brand_title') }}</h2>
                <p class="opacity-75 lh-lg mb-5" style="max-width: 350px">
                    {{ __('frontend.auth.forgot_brand_desc') }}
                </p>

                <div class="brand-badge shadow-sm">
                    <i class="fa-solid fa-shield-halved text-warning fs-4"></i>
                    <span class="small fw-bold">{{ __('frontend.auth.forgot_brand_badge') }}</span>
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
                <h3 class="fw-bold m-0">{{ __('frontend.auth.forgot_form_title') }}</h3>
                <p class="text-muted small mt-2">
                    {{ __('frontend.auth.forgot_form_desc') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group-custom mt-4">
                    <label>{{ __('frontend.auth.professional_email_address') }}</label>
                    <input type="email" name="email" class="input-custom shadow-none @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ old('email') }}" required autofocus />
                    @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <button type="submit" class="btn-cta-main w-100 py-3 mb-4 border-0 mt-3">
                    {{ __('frontend.auth.send_reset_link') }}
                </button>

                <div class="alert bg-light border-0 rounded-0 p-3 mt-2">
                    <div class="d-flex gap-3">
                        <i class="fas fa-info-circle text-az-blue mt-1"></i>
                        <p class="small text-muted mb-0">
                            {{ __('frontend.auth.spam_warning') }}
                        </p>
                    </div>
                </div>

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