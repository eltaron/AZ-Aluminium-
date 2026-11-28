@extends('layouts.app')

@section('title', ($page?->meta_title ?: $page->title ?? 'Terms of Service') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'AZ Aluminium terms of service — terms and conditions for product sales and installation.')

@push('styles')
<style>
.terms-section { padding: 70px 0; }
.terms-section h1 { font-size: 36px; font-weight: 700; color: var(--primary-blue); margin-bottom: 10px; }
.terms-section .lead-text { color: #64748b; font-size: 15px; line-height: 1.8; }
.terms-section .content-wrap h2 { font-size: 24px; font-weight: 700; color: var(--primary-blue); margin-top: 40px; margin-bottom: 14px; }
.terms-section .content-wrap h3 { font-size: 20px; font-weight: 600; color: var(--primary-blue); margin-top: 30px; margin-bottom: 10px; }
.terms-section .content-wrap p { color: #475569; font-size: 15px; line-height: 1.8; margin-bottom: 16px; }
.terms-section .content-wrap ul { padding-left: 20px; margin-bottom: 16px; }
.terms-section .content-wrap ul li { color: #475569; font-size: 14px; line-height: 1.8; margin-bottom: 6px; }
@media (max-width: 768px) { .terms-section { padding: 50px 0; } .terms-section h1 { font-size: 28px; } }
</style>
@endpush

@section('content')
<section class="terms-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h1>{{ $page->title ?? __('frontend.terms.title') }}</h1>
        <div class="content-wrap">
          {!! $page->content ?? '<p>' . __('frontend.terms.content_coming_soon') . '</p>' !!}
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
