@extends('layouts.app')

@section('title', ($page?->meta_title ?: $page->title ?? 'Privacy Policy') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'AZ Aluminium privacy policy — how we collect, use, and protect your personal data.')

@push('styles')
<style>
.pp-section { padding: 70px 0; }
.pp-section h1 { font-size: 36px; font-weight: 700; color: var(--primary-blue); margin-bottom: 10px; }
.pp-section .lead-text { color: #64748b; font-size: 15px; line-height: 1.8; }
.pp-section .content-wrap h2 { font-size: 24px; font-weight: 700; color: var(--primary-blue); margin-top: 40px; margin-bottom: 14px; }
.pp-section .content-wrap h3 { font-size: 20px; font-weight: 600; color: var(--primary-blue); margin-top: 30px; margin-bottom: 10px; }
.pp-section .content-wrap p { color: #475569; font-size: 15px; line-height: 1.8; margin-bottom: 16px; }
.pp-section .content-wrap ul { padding-left: 20px; margin-bottom: 16px; }
.pp-section .content-wrap ul li { color: #475569; font-size: 14px; line-height: 1.8; margin-bottom: 6px; }
@media (max-width: 768px) { .pp-section { padding: 50px 0; } .pp-section h1 { font-size: 28px; } }
</style>
@endpush

@section('content')
<section class="pp-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h1>{{ $page->title ?? __('frontend.privacy.title') }}</h1>
        <div class="content-wrap">
          {!! $page->content ?? '<p>' . __('frontend.privacy.content_coming_soon') . '</p>' !!}
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
