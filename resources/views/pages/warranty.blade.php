@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'Warranty') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'AZ Aluminium warranty coverage — terms, duration, and how to
    make a claim for your aluminium products.')
@section('og_title', $page?->meta_title ?: 'Warranty | AZ Aluminium')
@section('og_description', $page->meta_description ?? 'AZ Aluminium warranty coverage — terms, duration, and how to make
    a claim.')

    @push('styles')
        <style>
            .wr-hero {
                background: linear-gradient(135deg, #0a1929 0%, #1a365d 50%, #0a1929 100%);
                padding: 80px 0 70px;
                text-align: center;
                position: relative;
                overflow: hidden;
            }

            .wr-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                background: radial-gradient(circle at 20% 50%, rgba(255, 107, 0, 0.08) 0%, transparent 50%),
                    radial-gradient(circle at 80% 30%, rgba(0, 150, 200, 0.06) 0%, transparent 50%);
                pointer-events: none;
            }

            .wr-hero .wr-icon {
                font-size: 60px;
                color: var(--cta-orange);
                margin-bottom: 18px;
                opacity: .85;
                position: relative;
            }

            .wr-hero h1 {
                color: #fff;
                font-size: 40px;
                font-weight: 800;
                margin-bottom: 12px;
            }

            .wr-hero p {
                color: rgba(255, 255, 255, .7);
                max-width: 560px;
                margin: 0 auto;
                font-size: 16px;
                line-height: 1.7;
            }

            .wr-section {
                padding: 70px 0;
            }

            .wr-section.bg-fade {
                background: #f8fafc;
            }

            .wr-section h2.section-title {
                font-size: 30px;
                font-weight: 700;
                color: var(--primary-blue);
                margin-bottom: 14px;
            }

            .wr-section .section-sub {
                color: #94a3b8;
                font-size: 15px;
                margin-bottom: 40px;
            }

            .wr-intro p.lead-text {
                color: var(--header-gray);
                font-size: 15px;
                line-height: 1.8;
            }

            .wr-highlight {
                background: linear-gradient(135deg, #fef5ed, #fff8f3);
                border-left: 4px solid var(--cta-orange);
                border-radius: 0 14px 14px 0;
                padding: 26px 32px;
                margin: 28px 0;
            }

            .wr-highlight strong {
                color: var(--primary-blue);
            }

            .cov-grid .cov-card {
                background: #fff;
                border-radius: 18px;
                padding: 32px 24px;
                height: 100%;
                border: 1px solid #edf2f7;
                text-align: center;
                transition: .35s;
            }

            .cov-grid .cov-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 14px 40px rgba(0, 0, 0, .06);
                border-color: #e2e8f0;
            }

            .cov-grid .cov-card .cc-icon {
                font-size: 44px;
                margin-bottom: 14px;
                color: var(--cta-orange);
            }

            .cov-grid .cov-card .cc-years {
                font-size: 32px;
                font-weight: 800;
                color: var(--cta-orange);
                line-height: 1;
                margin-bottom: 4px;
            }

            .cov-grid .cov-card h5 {
                font-weight: 600;
                color: var(--primary-blue);
                margin-bottom: 8px;
            }

            .cov-grid .cov-card p {
                font-size: 13px;
                color: #64748b;
                margin: 0;
                line-height: 1.7;
            }

            .wr-terms .term-item {
                display: flex;
                gap: 18px;
                padding: 22px 28px;
                align-items: flex-start;
                background: #fff;
                border-radius: 16px;
                border: 1px solid #f1f5f9;
                transition: .25s;
            }

            .wr-terms .term-item:hover {
                border-color: #e2e8f0;
                box-shadow: 0 4px 16px rgba(0, 0, 0, .03);
            }

            .wr-terms .term-item .ti-icon {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                background: #f1f5f9;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                color: var(--primary-blue);
                flex-shrink: 0;
                margin-top: 2px;
            }

            .wr-terms .term-item h6 {
                font-weight: 600;
                color: var(--primary-blue);
                margin-bottom: 4px;
            }

            .wr-terms .term-item p {
                font-size: 13px;
                color: #64748b;
                margin: 0;
                line-height: 1.7;
            }

            .wr-exclude {
                background: #fff;
                border-radius: 20px;
                padding: 40px 44px;
                margin-top: 40px;
                border: 1px solid #edf2f7;
            }

            .wr-exclude h3 {
                font-size: 22px;
                font-weight: 700;
                color: var(--primary-blue);
                margin-bottom: 24px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .wr-exclude ul {
                list-style: none;
                padding: 0;
                margin: 0;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px 24px;
            }

            .wr-exclude ul li {
                padding: 10px 0;
                font-size: 13px;
                color: #64748b;
                display: flex;
                align-items: center;
                gap: 12px;
                border-bottom: 1px dashed #f1f5f9;
            }

            .wr-exclude ul li:last-child,
            .wr-exclude ul li:nth-last-child(2):nth-child(odd) {
                border-bottom: none;
            }

            .wr-exclude ul li i {
                color: #e53e3e;
                font-size: 14px;
            }

            .claim-steps .cs-card {
                text-align: center;
                padding: 36px 24px 32px;
                background: #fff;
                border-radius: 18px;
                height: 100%;
                border: 1px solid #edf2f7;
                transition: .35s;
                position: relative;
            }

            .claim-steps .cs-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 14px 40px rgba(0, 0, 0, .06);
            }

            .claim-steps .cs-card .cs-num {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--primary-blue), #1a365d);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 18px;
                margin: 0 auto 18px;
            }

            .claim-steps .cs-card h5 {
                font-weight: 600;
                color: var(--primary-blue);
                margin-bottom: 8px;
            }

            .claim-steps .cs-card p {
                font-size: 13px;
                color: #64748b;
                margin: 0;
                line-height: 1.7;
            }

            .wr-cta {
                padding: 70px 0;
                text-align: center;
            }

            .wr-cta h2 {
                font-size: 30px;
                font-weight: 700;
                color: var(--primary-blue);
                margin-bottom: 10px;
            }

            .wr-cta p {
                color: #94a3b8;
                max-width: 480px;
                margin: 0 auto 28px;
                font-size: 15px;
            }

            .wr-cta .btn-cta {
                padding: 16px 44px;
                border-radius: 14px;
                font-weight: 600;
                font-size: 15px;
                background: var(--primary-blue);
                color: #fff;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                transition: .3s;
                border: 2px solid transparent;
            }

            .wr-cta .btn-cta:hover {
                background: #15304a;
                transform: translateY(-2px);
            }

            @media (max-width: 768px) {
                .wr-hero {
                    padding: 60px 0 50px;
                }

                .wr-hero h1 {
                    font-size: 28px;
                }

                .wr-hero .wr-icon {
                    font-size: 48px;
                }

                .wr-section {
                    padding: 50px 0;
                }

                .wr-section h2.section-title {
                    font-size: 24px;
                }

                .wr-exclude {
                    padding: 28px 20px;
                }

                .wr-exclude ul {
                    grid-template-columns: 1fr;
                }

                .wr-exclude ul li:last-child {
                    border-bottom: none;
                }

                .wr-exclude ul li:nth-last-child(2):nth-child(odd) {
                    border-bottom: 1px dashed #f1f5f9;
                }
            }

            .page-content {
                padding: 50px 0;
            }

            .page-content>h2 {
                font-size: 30px;
                font-weight: 700;
                color: var(--primary-blue);
                margin-bottom: 14px;
            }

            .page-content>p {
                color: var(--header-gray);
                font-size: 15px;
                line-height: 1.8;
                margin-bottom: 16px;
            }

            .page-content>ul {
                list-style: none;
                padding: 0;
                margin: 0 0 20px;
            }

            .page-content>ul li {
                padding: 7px 0;
                font-size: 14px;
                color: #64748b;
                border-bottom: 1px dashed #f0f0f0;
            }
        </style>
    @endpush

@section('content')
    <section class="wr-hero">
        <div class="container">
            <div class="wr-icon"><i class="fa-solid fa-certificate"></i></div>
            <h1>{{ $page->title ?? __('frontend.warranty.title') }}</h1>
            <p>{{ $page->meta_description ?? __('frontend.warranty.subtitle') }}
            </p>
        </div>
    </section>

    <section class="wr-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @if ($page?->content)
                        {!! $page->content !!}
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="wr-section bg-fade">
        <div class="container cov-grid">
            <h2 class="section-title text-center">{{ __('frontend.static.pages_warranty.warranty_coverage_by_product') }}</h2>
            <p class="section-sub text-center">{{ __('frontend.static.pages_warranty.industry_leading_coverage_tailored_to_ea') }}</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-door-open"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.10_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.doors_windows') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.comprehensive_cover_on_aluminium_profile') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-umbrella"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.10_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.pergolas_verandas') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.covers_structural_frame_louvre_mechanis') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-window-restore"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.8_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.glass_wall_systems') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.warranty_on_aluminium_frames_sliding_tr') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-shield"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.5_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.roller_shutters') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.covers_slats_guides_motor_unit_and_co') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-paint-roller"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.10_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.powder_coating') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.guaranteed_against_peeling_chalking_or') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cov-card">
                        <div class="cc-icon"><i class="fa-solid fa-toolbox"></i></div>
                        <div class="cc-years">{{ __('frontend.static.pages_warranty.2_years') }}</div>
                        <h5>{{ __('frontend.static.pages_warranty.installation_workmanship') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.covers_all_installation_work_performed_b') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wr-section wr-terms">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="section-title text-center">{{ __('frontend.static.pages_warranty.warranty_terms') }}</h2>
                    <p class="section-sub text-center">{{ __('frontend.static.pages_warranty.understand_the_full_scope_of_your_warran') }}</p>
                    <div class="d-flex flex-column gap-3">
                        <div class="term-item">
                            <div class="ti-icon"><i class="fa-solid fa-calendar"></i></div>
                            <div>
                                <h6>{{ __('frontend.static.pages_warranty.warranty_period') }}</h6>
                                <p>{{ __('frontend.static.pages_warranty.warranty_coverage_begins_on_the_date_of') }}</p>
                            </div>
                        </div>
                        <div class="term-item">
                            <div class="ti-icon"><i class="fa-solid fa-handshake"></i></div>
                            <div>
                                <h6>{{ __('frontend.static.pages_warranty.transferability') }}</h6>
                                <p>{{ __('frontend.static.pages_warranty.warranty_is_transferable_to_new_property') }}</p>
                            </div>
                        </div>
                        <div class="term-item">
                            <div class="ti-icon"><i class="fa-solid fa-clipboard"></i></div>
                            <div>
                                <h6>{{ __('frontend.static.pages_warranty.what_is_covered') }}</h6>
                                <p>{{ __('frontend.static.pages_warranty.manufacturing_defects_in_aluminium_profi') }}</p>
                            </div>
                        </div>
                        <div class="term-item">
                            <div class="ti-icon"><i class="fa-solid fa-note-sticky"></i></div>
                            <div>
                                <h6>{{ __('frontend.static.pages_warranty.claim_requirements') }}</h6>
                                <p>{{ __('frontend.static.pages_warranty.valid_proof_of_purchase_installation_ce') }}</p>
                            </div>
                        </div>
                        <div class="term-item">
                            <div class="ti-icon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <h6>{{ __('frontend.static.pages_warranty.resolution_timeline') }}</h6>
                                <p>{{ __('frontend.static.pages_warranty.we_aim_to_acknowledge_warranty_claims_wi') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="wr-exclude">
                        <h3><i class="fa-solid fa-circle-exclamation" style="color:#e53e3e;"></i> {{ __('frontend.static.pages_warranty.what_is_not_covered') }}</h3>
                        <ul>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.damage_from_improper_use_misuse_or_abu') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.normal_wear_and_tear_scratches_minor_m') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.external_factor_damage_storms_flood') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.non_certified_or_unauthorised_installati') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.glass_breakage_separate_manufacturer_wa') }}
                            </li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.colour_variation_from_ageing_or_environm') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.failure_to_follow_maintenance_guidelines') }}</li>
                            <li><i class="fa-solid fa-circle-xmark"></i> {{ __('frontend.static.pages_warranty.unauthorised_third_party_modifications_o') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wr-section bg-fade claim-steps">
        <div class="container">
            <h2 class="section-title text-center">{{ __('frontend.static.pages_warranty.how_to_make_a_warranty_claim') }}</h2>
            <p class="section-sub text-center">{{ __('frontend.static.pages_warranty.simple_process_designed_to_get_you_back') }}</p>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="cs-card">
                        <div class="cs-num">1</div>
                        <h5>{{ __('frontend.static.pages_warranty.document_the_issue') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.take_clear_photos_or_videos_of_the_defec') }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="cs-card">
                        <div class="cs-num">2</div>
                        <h5>{{ __('frontend.static.pages_warranty.submit_a_claim') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.fill_out_our_warranty_claim_form_or_cont') }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="cs-card">
                        <div class="cs-num">3</div>
                        <h5>{{ __('frontend.static.pages_warranty.assessment') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.our_warranty_team_reviews_your_claim_and') }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="cs-card">
                        <div class="cs-num">4</div>
                        <h5>{{ __('frontend.static.pages_warranty.resolution') }}</h5>
                        <p>{{ __('frontend.static.pages_warranty.approved_claims_are_resolved_through_rep') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wr-cta">
        <div class="container">
            <h2>{{ __('frontend.static.pages_warranty.register_your_product') }}</h2>
            <p>{{ __('frontend.static.pages_warranty.register_your_newly_installed_az_alumini') }}</p>
            <a href="{{ route('contact') }}" class="btn-cta"><i class="fa-solid fa-file-lines"></i> {{ __('frontend.static.pages_warranty.register_your') }}</a>
        </div>
    </section>
@endsection
