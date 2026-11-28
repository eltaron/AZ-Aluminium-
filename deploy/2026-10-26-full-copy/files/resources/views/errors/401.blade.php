@extends('layouts.app')

@section('title', '401 Unauthorized')

@section('content')
<section class="error-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 fw-bold text-warning">401</h1>
                    <h2 class="mb-3">{{ __('frontend.static.errors_401.unauthorized') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.static.errors_401.you_need_to_log_in_to_access_this_page') }}</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>{{ __('frontend.static.errors_401.log_in') }}
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg ms-2">
                        <i class="fas fa-home me-2"></i>{{ __('frontend.static.errors_401.home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
