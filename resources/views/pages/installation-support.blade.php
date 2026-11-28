@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'Installation Support') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'Professional installation support for all AZ Aluminium products. Expert fitting for doors, windows, pergolas, and more.')
@section('og_title', $page?->meta_title ?: 'Installation Support | AZ Aluminium')
@section('og_description', $page->meta_description ?? 'Professional installation support from AZ Aluminium certified teams.')

@push('styles')
<style>
.in-hero {
  background: linear-gradient(135deg, #0a1929 0%, #1a365d 50%, #0a1929 100%);
  padding: 80px 0 70px; text-align: center; position: relative; overflow: hidden;
}
.in-hero::before {
  content: ''; position: absolute; inset: 0;
  background: radial-gradient(circle at 20% 50%, rgba(255,107,0,0.08) 0%, transparent 50%),
    radial-gradient(circle at 80% 30%, rgba(0,150,200,0.06) 0%, transparent 50%);
  pointer-events: none;
}
.in-hero .in-icon { font-size: 60px; color: var(--cta-orange); margin-bottom: 18px; opacity: .85; }
.in-hero h1 { color: #fff; font-size: 38px; font-weight: 800; margin-bottom: 12px; }
.in-hero p { color: rgba(255,255,255,.7); max-width: 560px; margin: 0 auto; font-size: 16px; line-height: 1.7; }
.in-section { padding: 70px 0; }
.in-section.bg-fade { background: #f8fafc; }
.in-section h2.section-title { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 14px; }
.in-section .section-sub { color: #94a3b8; font-size: 15px; margin-bottom: 40px; }
.in-process .ps-card {
  text-align: center; padding: 36px 24px 32px; background: #fff; border-radius: 18px;
  height: 100%; border: 1px solid #edf2f7; transition: .35s;
}
.in-process .ps-card:hover { transform: translateY(-5px); box-shadow: 0 14px 40px rgba(0,0,0,.06); }
.in-process .ps-card .ps-num {
  width: 46px; height: 46px; border-radius: 50%;
  background: var(--cta-orange); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 18px; margin: 0 auto 16px;
}
.in-process .ps-card h5 { font-weight: 600; color: var(--primary-blue); margin-bottom: 8px; }
.in-process .ps-card p { font-size: 13px; color: #64748b; margin: 0; line-height: 1.7; }
.in-services .sv-card {
  background: #fff; border-radius: 18px; padding: 32px 28px; height: 100%;
  border: 1px solid #edf2f7; transition: .35s;
}
.in-services .sv-card:hover { transform: translateY(-4px); box-shadow: 0 12px 35px rgba(0,0,0,.05); }
.in-services .sv-card .sv-icon { font-size: 38px; color: var(--cta-orange); margin-bottom: 16px; }
.in-services .sv-card h5 { font-weight: 600; color: var(--primary-blue); margin-bottom: 10px; }
.in-services .sv-card p { font-size: 13px; color: #64748b; margin: 0; line-height: 1.7; }
.in-faq .accordion-item { border: 1px solid #edf2f7; border-radius: 14px !important; margin-bottom: 10px; overflow: hidden; }
.in-faq .accordion-button { font-weight: 600; color: var(--primary-blue); padding: 18px 22px; font-size: 15px; }
.in-faq .accordion-button:not(.collapsed) { background: transparent; box-shadow: none; color: var(--cta-orange); }
.in-faq .accordion-body { padding: 0 22px 18px; color: #64748b; font-size: 14px; line-height: 1.7; }
.in-faq .accordion-body a { color: var(--cta-orange); font-weight: 600; text-decoration: none; }
.in-cta { padding: 70px 0; text-align: center; }
.in-cta h2 { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 10px; }
.in-cta p { color: #94a3b8; max-width: 480px; margin: 0 auto 28px; font-size: 15px; }
.in-cta .btn-cta {
  padding: 16px 44px; border-radius: 14px; font-weight: 600; font-size: 15px;
  background: var(--primary-blue); color: #fff; text-decoration: none;
  display: inline-flex; align-items: center; gap: 10px; transition: .3s;
}
.in-cta .btn-cta:hover { background: #15304a; transform: translateY(-2px); }
@media (max-width: 768px) {
  .in-hero { padding: 60px 0 50px; }
  .in-hero h1 { font-size: 26px; }
  .in-hero .in-icon { font-size: 48px; }
  .in-section { padding: 50px 0; }
  .in-section h2.section-title { font-size: 24px; }
}
.page-content { padding: 50px 0; }
.page-content .container > h2,
.page-content > h2 { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 14px; }
.page-content .container > p,
.page-content > p { color: var(--header-gray); font-size: 15px; line-height: 1.8; margin-bottom: 16px; }
.page-content .container > ul,
.page-content > ul { list-style: none; padding: 0; margin: 0 0 20px; }
.page-content .container > ul li,
.page-content > ul li { padding: 7px 0; font-size: 14px; color: #64748b; border-bottom: 1px dashed #f0f0f0; }
</style>
@endpush

@section('content')
<section class="in-hero">
  <div class="container">
    <div class="in-icon"><i class="fa-solid fa-helmet-safety"></i></div>
    <h1>{{ $page->title ?? __('frontend.installation.title') }}</h1>
    <p>{{ $page->meta_description ?? __('frontend.installation.subtitle') }}</p>
  </div>
</section>

<section class="in-section in-process">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_installation_support.our_installation_process') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_installation_support.a_proven_four_step_approach_to_flawless') }}</p>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="ps-card">
          <div class="ps-num">1</div>
          <h5>{{ __('frontend.static.pages_installation_support.site_survey') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.our_engineer_visits_your_property_to_tak') }}</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="ps-card">
          <div class="ps-num">2</div>
          <h5>{{ __('frontend.static.pages_installation_support.preparation') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.we_prepare_the_site_remove_old_installa') }}</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="ps-card">
          <div class="ps-num">3</div>
          <h5>{{ __('frontend.static.pages_installation_support.installation') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.certified_technicians_carry_out_the_inst') }}</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="ps-card">
          <div class="ps-num">4</div>
          <h5>{{ __('frontend.static.pages_installation_support.quality_check') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.we_perform_a_full_inspection_test_all_m') }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="in-section bg-fade in-services">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_installation_support.installation_services') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_installation_support.comprehensive_fitting_solutions_for_ever') }}</p>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-building"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.door_window_fitting') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.precision_installation_of_aluminium_door') }}</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-umbrella"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.pergola_veranda_assembly') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.full_assembly_of_bioclimatic_pergolas_w') }}</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-window-restore"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.glass_wall_systems') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.expert_installation_of_sliding_and_foldi') }}</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-shield"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.roller_shutters') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.professional_mounting_of_manual_and_moto') }}</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-bolt"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.electrical_integration') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.wiring_and_configuration_of_motorised_sy') }}</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="sv-card">
          <div class="sv-icon"><i class="fa-solid fa-ruler-combined"></i></div>
          <h5>{{ __('frontend.static.pages_installation_support.custom_modifications') }}</h5>
          <p>{{ __('frontend.static.pages_installation_support.on_site_adjustments_custom_fitting_solu') }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="in-section in-faq">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_installation_support.installation_faqs') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_installation_support.common_questions_about_our_installation') }}</p>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="installFaq">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#i1">
                {{ __('frontend.static.pages_installation_support.how_long_does_installation_typically_tak') }}
              </button>
            </h3>
            <div id="i1" class="accordion-collapse collapse" data-bs-parent="#installFaq">
              <div class="accordion-body">
                Most standard installations (doors or windows) take 1–2 days. Larger projects like pergolas or winter gardens may take 3–7 days depending on complexity and site conditions.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#i2">
                {{ __('frontend.static.pages_installation_support.do_i_need_to_prepare_anything_before_ins') }}
              </button>
            </h3>
            <div id="i2" class="accordion-collapse collapse" data-bs-parent="#installFaq">
              <div class="accordion-body">
                We recommend clearing the work area of furniture and decorations. Ensure there is clear access to the installation site. Our team will advise on any specific preparations during the site survey.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#i3">
                {{ __('frontend.static.pages_installation_support.is_installation_covered_under_warranty') }}
              </button>
            </h3>
            <div id="i3" class="accordion-collapse collapse" data-bs-parent="#installFaq">
              <div class="accordion-body">
                Yes, all installations performed by AZ Aluminium certified teams come with a 2-year workmanship warranty. See our <a href="{{ route('warranty') }}">Warranty</a> page for full details.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#i4">
                {{ __('frontend.static.pages_installation_support.can_you_install_on_existing_structures') }}
              </button>
            </h3>
            <div id="i4" class="accordion-collapse collapse" data-bs-parent="#installFaq">
              <div class="accordion-body">
                Absolutely. We frequently retrofit new aluminium systems into existing openings and structures. Our site survey will assess the condition and determine the best approach for your project.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="page-content">@if($page?->content){!! $page->content !!}@endif</div>

<section class="in-cta">
  <div class="container">
    <h2>{{ __('frontend.static.pages_installation_support.ready_to_get_started') }}</h2>
    <p>{{ __('frontend.static.pages_installation_support.schedule_a_free_site_survey_or_request_a') }}</p>
    <a href="{{ route('contact') }}" class="btn-cta"><i class="fa-solid fa-calendar-check"></i> {{ __('frontend.static.pages_installation_support.book_a_site_survey') }}</a>
  </div>
</section>
@endsection
