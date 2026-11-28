@extends('layouts.app')

@section('title', '403 Forbidden')

@section('content')
<section class="error-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 fw-bold text-danger">403</h1>
                    <h2 class="mb-3">{{ __('frontend.static.errors_403.forbidden') }}</h2>
                    <p class="text-muted mb-4">{{ __('frontend.static.errors_403.you_do_not_have_permission_to_access_thi') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>{{ __('frontend.static.errors_403.back_to_home') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
