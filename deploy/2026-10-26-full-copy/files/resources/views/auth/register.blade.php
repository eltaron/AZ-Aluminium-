@extends('layouts.auth')

@section('title', 'Register | AZ Aluminium Portal')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-brand-panel">
            <div class="panel-content">
                <h2 class="fw-bold mb-3">{{ __('frontend.auth.register_brand_title') }}</h2>
                <p class="opacity-75 lh-lg mb-5" style="max-width: 350px">
                    {{ __('frontend.auth.register_brand_desc') }}
                </p>

                <div class="brand-badge shadow-sm">
                    <i class="fa-solid fa-hard-hat text-warning fs-4"></i>
                    <span class="small fw-bold">{{ __('frontend.auth.register_brand_badge') }}</span>
                </div>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="form-header mb-4">
                <h3 class="fw-bold m-0">{{ __('frontend.auth.register_form_title') }}</h3>
                <p class="text-muted small">
                    {{ __('frontend.auth.register_form_desc') }}
                </p>
            </div>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12 form-group-custom">
                        <label>{{ __('frontend.static.auth_register.full_name') }}</label>
                        <input type="text" name="name" class="input-custom @error('name') is-invalid @enderror" placeholder="John Doe" value="{{ old('name') }}" required autofocus />
                        @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>

                    <div class="col-md-12 form-group-custom">
                        <label>{{ __('frontend.auth.professional_email') }}</label>
                        <input type="email" name="email" class="input-custom @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ old('email') }}" required />
                        @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>

                    <div class="col-md-6 form-group-custom">
                        <label>{{ __('frontend.auth.password') }}</label>
                        <input type="password" name="password" class="input-custom @error('password') is-invalid @enderror" placeholder="••••••••" required />
                        @error('password') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>

                    <div class="col-md-6 form-group-custom">
                        <label>{{ __('frontend.auth.confirm_password') }}</label>
                        <input type="password" name="password_confirmation" class="input-custom" placeholder="••••••••" required />
                    </div>
                </div>

                <div class="form-group-custom mt-3">
                    <label>{{ __('frontend.auth.register_as') }}</label>
                    <div class="d-flex gap-3">
                        <label class="flex-fill d-flex align-items-center gap-2 p-3 border rounded-2" style="cursor:pointer;transition:.2s;{{ old('role') === 'customer' ? 'border-color:#1a3652;background:#f0fdf4;' : '' }}">
                            <input type="radio" name="role" value="customer" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }} style="accent-color:var(--cta-orange);" />
                            <span class="small fw-bold" style="color:var(--primary-blue);">{{ __('frontend.auth.customer') }}</span>
                        </label>
                        <label class="flex-fill d-flex align-items-center gap-2 p-3 border rounded-2" style="cursor:pointer;transition:.2s;{{ old('role') === 'vendor' ? 'border-color:#1a3652;background:#f0fdf4;' : '' }}">
                            <input type="radio" name="role" value="vendor" {{ old('role') === 'vendor' ? 'checked' : '' }} style="accent-color:var(--cta-orange);" />
                            <span class="small fw-bold" style="color:var(--primary-blue);">{{ __('frontend.auth.vendor_supplier') }}</span>
                        </label>
                    </div>
                    @error('role') <span class="text-danger small"><strong>{{ $message }}</strong></span> @enderror
                </div>

                <div class="check-group mb-4">
                    <input type="checkbox" id="terms" name="terms" required />
                    <label for="terms" class="check-text">
                        {{ __('frontend.auth.agree_to') }}
                        <a href="{{ route('terms') }}" class="text-az-blue fw-bold text-decoration-none border-bottom">{{ __('frontend.auth.terms_of_service') }}</a>
                        {{ __('frontend.auth.and') }}
                        <a href="{{ route('privacy-policy') }}" class="text-az-blue fw-bold text-decoration-none border-bottom">{{ __('frontend.auth.privacy_policy') }}</a>.
                    </label>
                </div>

                <button type="submit" class="btn-cta-main w-100 py-3 mb-4 border-0">
                    {{ __('frontend.auth.register_button') }}
                </button>

                <div class="text-center position-relative my-4">
                    <hr class="opacity-10" />
                    <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small fw-bold" style="font-size: 10px">{{ __('frontend.auth.quick_register') }}</span>
                </div>

                <div class="social-login-row">
                    <a href="{{ route('google.redirect') }}" class="social-btn w-100 text-decoration-none">
                        <img src="https://img.icons8.com/color/24/000000/google-logo.png" alt="Google" />
                        {{ __('frontend.auth.google_register') }}
                    </a>
                </div>

                <div class="mt-4 text-center">
                    <p class="small text-muted">
                        {{ __('frontend.auth.have_account') }}
                        <a href="{{ route('login') }}" class="text-az-blue fw-bold text-decoration-none ms-1">{{ __('frontend.auth.login_link') }}</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection