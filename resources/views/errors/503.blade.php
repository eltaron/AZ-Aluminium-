@extends('layouts.app')

@section('title', '503 Service Unavailable')

@section('content')
<section class="error-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 fw-bold text-secondary">503</h1>
                    <h2 class="mb-3">{{ __('frontend.static.errors_503.service_unavailable') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.static.errors_503.we_are_currently_performing_maintenance') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>{{ __('frontend.static.errors_503.back_to_home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
