@extends('layouts.app')

@section('title', '419 Page Expired')

@section('content')
<section class="error-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 fw-bold text-warning">419</h1>
                    <h2 class="mb-3">{{ __('frontend.static.errors_419.page_expired') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.static.errors_419.your_session_has_expired_please_refresh') }}</p>
                    <a href="{{ url()->previous() }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-redo me-2"></i>{{ __('frontend.static.errors_419.try_again') }}
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg ms-2">
                        <i class="fas fa-home me-2"></i>{{ __('frontend.static.errors_419.home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
