@extends('layouts.app')

@section('title', '404 Page Not Found')

@section('content')
<section class="error-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 fw-bold text-primary">404</h1>
                    <h2 class="mb-3">{{ __('frontend.static.errors_404.page_not_found') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.static.errors_404.the_page_you_are_looking_for_might_have') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>{{ __('frontend.static.errors_404.back_to_home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
