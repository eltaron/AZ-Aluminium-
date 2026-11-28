@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'Maintenance Guide') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'Keep your AZ Aluminium products in peak condition with our expert maintenance guides for doors, windows, pergolas, and more.')
@section('og_title', $page?->meta_title ?: 'Maintenance Guide | AZ Aluminium')
@section('og_description', $page->meta_description ?? 'Expert maintenance guides for your AZ Aluminium products.')

@push('styles')
<style>
.mt-hero {
  background: linear-gradient(135deg, #0a1929 0%, #1a365d 50%, #0a1929 100%);
  padding: 80px 0 70px; text-align: center; position: relative; overflow: hidden;
}
.mt-hero::before {
  content: ''; position: absolute; inset: 0;
  background: radial-gradient(circle at 20% 50%, rgba(255,107,0,0.08) 0%, transparent 50%),
    radial-gradient(circle at 80% 30%, rgba(0,150,200,0.06) 0%, transparent 50%);
  pointer-events: none;
}
.mt-hero .mt-icon { font-size: 60px; color: var(--cta-orange); margin-bottom: 18px; opacity: .85; }
.mt-hero h1 { color: #fff; font-size: 40px; font-weight: 800; margin-bottom: 12px; }
.mt-hero p { color: rgba(255,255,255,.7); max-width: 560px; margin: 0 auto; font-size: 16px; line-height: 1.7; }
.mt-section { padding: 70px 0; }
.mt-section.bg-fade { background: #f8fafc; }
.mt-section h2.section-title { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 14px; }
.mt-section .section-sub { color: #94a3b8; font-size: 15px; margin-bottom: 40px; }
.mt-tabs .nav-pills { justify-content: center; gap: 10px; margin-bottom: 44px; flex-wrap: wrap; }
.mt-tabs .nav-pills .nav-link {
  padding: 11px 26px; border-radius: 50px; font-weight: 500; font-size: 14px;
  color: var(--primary-blue); border: 1px solid #e2e8f0; background: #fff; transition: .3s;
}
.mt-tabs .nav-pills .nav-link:hover { border-color: var(--cta-orange); color: var(--cta-orange); }
.mt-tabs .nav-pills .nav-link.active { background: var(--primary-blue); color: #fff; border-color: var(--primary-blue); }
.mt-card {
  background: #fff; border-radius: 18px; padding: 30px 28px; height: 100%;
  border: 1px solid #edf2f7; transition: .3s;
}
.mt-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,.04); border-color: #e2e8f0; }
.mt-card .mc-icon { font-size: 34px; color: var(--cta-orange); margin-bottom: 14px; }
.mt-card h5 { font-weight: 600; color: var(--primary-blue); margin-bottom: 14px; font-size: 17px; }
.mt-card ul { list-style: none; padding: 0; margin: 0; }
.mt-card ul li { padding: 7px 0; font-size: 13px; color: #64748b; border-bottom: 1px dashed #f0f0f0; display: flex; align-items: flex-start; gap: 10px; }
.mt-card ul li:last-child { border-bottom: none; }
.mt-card ul li i { color: var(--primary-blue); margin-top: 4px; flex-shrink: 0; font-size: 12px; }
.season-grid .sc-card {
  background: #fff; border-radius: 18px; padding: 30px 24px; height: 100%;
  border: 1px solid #edf2f7; text-align: center; transition: .35s;
}
.season-grid .sc-card:hover { transform: translateY(-4px); box-shadow: 0 12px 35px rgba(0,0,0,.05); }
.season-grid .sc-card .sc-icon { font-size: 42px; margin-bottom: 14px; }
.season-grid .sc-card h5 { font-weight: 600; color: var(--primary-blue); margin-bottom: 12px; }
.season-grid .sc-card ul { text-align: left; list-style: none; padding: 0; margin: 12px 0 0; }
.season-grid .sc-card ul li { padding: 5px 0; font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 8px; }
.season-grid .sc-card ul li i { font-size: 10px; }
.mt-tips .tip-item { display: flex; gap: 20px; padding: 22px 0; border-bottom: 1px solid #edf2f7; }
.mt-tips .tip-item:last-child { border-bottom: none; }
.mt-tips .tip-item .tip-num {
  width: 46px; height: 46px; min-width: 46px;
  background: linear-gradient(135deg, var(--primary-blue), #1a365d); color: #fff;
  border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px;
}
.mt-tips .tip-item .tip-content h6 { font-weight: 600; color: var(--primary-blue); margin-bottom: 4px; }
.mt-tips .tip-item .tip-content p { font-size: 13px; color: #64748b; margin: 0; line-height: 1.7; }
.mt-cta { padding: 70px 0; text-align: center; }
.mt-cta h2 { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 10px; }
.mt-cta p { color: #94a3b8; max-width: 480px; margin: 0 auto 28px; font-size: 15px; }
.mt-cta .btn-cta {
  padding: 16px 44px; border-radius: 14px; font-weight: 600; font-size: 15px;
  background: var(--primary-blue); color: #fff; text-decoration: none;
  display: inline-flex; align-items: center; gap: 10px; transition: .3s;
}
.mt-cta .btn-cta:hover { background: #15304a; transform: translateY(-2px); }
@media (max-width: 768px) {
  .mt-hero { padding: 60px 0 50px; }
  .mt-hero h1 { font-size: 28px; }
  .mt-hero .mt-icon { font-size: 48px; }
  .mt-section { padding: 50px 0; }
  .mt-section h2.section-title { font-size: 24px; }
  .mt-card { padding: 24px 20px; }
  .mt-tabs .nav-pills .nav-link { padding: 9px 18px; font-size: 13px; }
}
.page-content { padding: 50px 0; }
.page-content > h2 { font-size: 30px; font-weight: 700; color: var(--primary-blue); margin-bottom: 14px; }
.page-content > p { color: var(--header-gray); font-size: 15px; line-height: 1.8; margin-bottom: 16px; }
.page-content > ul { list-style: none; padding: 0; margin: 0 0 20px; }
.page-content > ul li { padding: 7px 0; font-size: 14px; color: #64748b; border-bottom: 1px dashed #f0f0f0; }
</style>
@endpush

@section('content')
<section class="mt-hero">
  <div class="container">
    <div class="mt-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
    <h1>{{ $page->title ?? __('frontend.maintenance.title') }}</h1>
    <p>{{ $page->meta_description ?? __('frontend.maintenance.subtitle') }}</p>
  </div>
</section>

<section class="mt-section mt-tabs">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_maintenance_guide.product_care_guides') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_maintenance_guide.select_a_product_category_for_detailed_m') }}</p>
    <ul class="nav nav-pills" id="maintTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#doors">{{ __('frontend.static.pages_maintenance_guide.doors_windows') }}</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pergolas">{{ __('frontend.static.pages_maintenance_guide.pergolas_verandas') }}</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#glass">{{ __('frontend.static.pages_maintenance_guide.glass_walls') }}</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#shutters">{{ __('frontend.static.pages_maintenance_guide.roller_shutters') }}</button>
      </li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="doors">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-door-open"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.cleaning') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.wipe_frames_with_mild_soap_and_warm_wate') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.rinse_thoroughly_with_clean_water_av') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.clean_glass_with_a_standard_glass_cleane') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.dry_all_surfaces_to_prevent_water_spots') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-oil-can"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.lubrication') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.apply_silicone_based_lubricant_to_hinges') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.avoid_oil_based_lubricants_that_attract') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.wipe_excess_lubricant_after_application') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_and_lubricate_locking_mechanisms_a') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-eye"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.inspection') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_weather_seals_for_cracks_or_wear_e') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_all_moving_parts_for_smooth_operati') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.inspect_drainage_channels_for_blockages') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.tighten_any_loose_screws_or_fittings') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.common_issues_fixes') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.sticky_operation_clean_tracks_and_ap') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.drafts_inspect_and_replace_worn_weat') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.condensation_check_drainage_and_impr') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.loose_handle_tighten_internal_fixing') }}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="pergolas">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-umbrella"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.frame_louvres') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.clean_aluminium_profiles_with_mild_deter') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.remove_debris_from_louvre_drainage_track') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_louvre_alignment_and_adjust_if_nee') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.inspect_all_bolts_and_brackets_for_tight') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-bolt"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.motor_electronics') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_motorised_operation_monthly') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.keep_control_unit_dry_and_free_from_dust') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.replace_remote_batteries_annually') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_wind_rain_sensor_function_before_s') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-snowflake"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.winter_care') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.clear_snow_accumulation_from_louvres_pro') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_for_ice_buildup_in_drainage_channe') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.store_removable_cushions_and_accessories') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.ensure_led_lighting_seals_are_intact') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-calendar"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.annual_service') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.schedule_a_professional_inspection_yearl') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.lubricate_all_pivot_points_and_moving_jo') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.tighten_all_structural_connections') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.update_firmware_for_smart_pergola_system') }}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="glass">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-window-restore"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.glass_care') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.clean_glass_with_non_abrasive_cleaners_a') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.avoid_hard_water_use_deionised_water') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_for_chips_or_cracks_after_storms') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.keep_glass_edge_seals_clean_and_dry') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-arrows-left-right"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.sliding_mechanism') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.keep_bottom_tracks_clean_from_dirt_and_g') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.apply_silicone_lubricant_to_rollers_annu') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_roller_alignment_for_smooth_glidin') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.adjust_roller_height_if_door_drags') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-shield"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.seals_weatherproofing') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.inspect_perimeter_seals_for_wear_every_6') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.replace_damaged_brush_seals_promptly') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_drainage_weep_holes_are_clear') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_water_tightness_after_heavy_rain') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-lock"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.locking_systems') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_multi_point_locks_regularly') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.lubricate_lock_mechanism_with_graphite_p') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_that_all_locking_points_engage_ful') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.tighten_any_loose_strike_plates') }}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="shutters">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-rectangle-list"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.slats_guides') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.clean_slats_with_a_damp_cloth_and_mild_d') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.keep_side_guide_tracks_free_of_debris') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_for_bent_or_damaged_slats_after_st') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.ensure_bottom_bar_is_level_and_secure') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-motorcycle"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.motor_controls') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_motor_operation_weekly_during_heavy') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.listen_for_unusual_noises_during_operati') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.keep_control_switches_clean_and_dry') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_emergency_manual_override_function') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-weight-scale"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.belt_spring_tension') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.check_belt_tension_every_6_months') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.listen_for_clicking_or_slipping_sounds') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.adjust_spring_tension_if_shutter_drops_u') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.professional_servicing_recommended_every') }}</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mt-card">
              <div class="mc-icon"><i class="fa-solid fa-clipboard"></i></div>
              <h5>{{ __('frontend.static.pages_maintenance_guide.seasonal_checks') }}</h5>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> Check drainage at bottom of shutter box</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.remove_ice_buildup_gently_never_forc') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.inspect_housing_for_water_ingress_after') }}</li>
                <li><i class="fa-solid fa-circle-check"></i> {{ __('frontend.static.pages_maintenance_guide.test_photocell_sensors_for_safety_functi') }}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mt-section bg-fade season-grid">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_maintenance_guide.seasonal_maintenance_checklist') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_maintenance_guide.stay_on_top_of_your_product_care_through') }}</p>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="sc-card">
          <div class="sc-icon" style="color:#38a169;"><i class="fa-solid fa-seedling"></i></div>
          <h5>{{ __('frontend.static.pages_maintenance_guide.spring') }}</h5>
          <ul>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.clean_all_tracks_and_guides') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.test_motorised_systems') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.check_seals_after_winter') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.lubricate_moving_parts') }}</li>
          </ul>
        </div>
      </div>
      <div class="col-md-3">
        <div class="sc-card">
          <div class="sc-icon" style="color:#ed8936;"><i class="fa-solid fa-sun"></i></div>
          <h5>{{ __('frontend.static.pages_maintenance_guide.summer') }}</h5>
          <ul>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.clean_glass_surfaces_regularly') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.check_insect_screens') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.test_pergola_louvre_operation') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.inspect_external_fittings') }}</li>
          </ul>
        </div>
      </div>
      <div class="col-md-3">
        <div class="sc-card">
          <div class="sc-icon" style="color:#dd6b20;"><i class="fa-solid fa-leaf"></i></div>
          <h5>{{ __('frontend.static.pages_maintenance_guide.autumn') }}</h5>
          <ul>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.clear_leaves_from_drainage') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.check_weather_seals') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.prepare_for_winter_storms') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.test_wind_sensors') }}</li>
          </ul>
        </div>
      </div>
      <div class="col-md-3">
        <div class="sc-card">
          <div class="sc-icon" style="color:#3182ce;"><i class="fa-solid fa-snowflake"></i></div>
          <h5>{{ __('frontend.static.pages_maintenance_guide.winter') }}</h5>
          <ul>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.remove_snow_from_louvres') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.check_for_ice_damage') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.avoid_forcing_frozen_parts') }}</li>
            <li><i class="fa-solid fa-circle" style="color:var(--primary-blue);"></i> {{ __('frontend.static.pages_maintenance_guide.monitor_condensation_levels') }}</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mt-section mt-tips">
  <div class="container">
    <h2 class="section-title text-center">{{ __('frontend.static.pages_maintenance_guide.pro_tips_for_long_lasting_performance') }}</h2>
    <p class="section-sub text-center">{{ __('frontend.static.pages_maintenance_guide.simple_habits_that_extend_the_life_of_yo') }}</p>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="tip-item">
          <div class="tip-num">1</div>
          <div class="tip-content">
            <h6>{{ __('frontend.static.pages_maintenance_guide.use_the_right_cleaning_products') }}</h6>
            <p>Never use abrasive cleaners, bleach, or acidic products on aluminium surfaces. Stick to pH-neutral detergents and soft microfiber cloths to protect the anodised or powder-coated finish.</p>
          </div>
        </div>
        <div class="tip-item">
          <div class="tip-num">2</div>
          <div class="tip-content">
            <h6>{{ __('frontend.static.pages_maintenance_guide.catch_issues_early') }}</h6>
            <p>A small squeak or stiff operation today is a bigger problem tomorrow. Address minor issues as soon as you notice them — a drop of lubricant now can save a costly repair later.</p>
          </div>
        </div>
        <div class="tip-item">
          <div class="tip-num">3</div>
          <div class="tip-content">
            <h6>{{ __('frontend.static.pages_maintenance_guide.don_t_force_stuck_parts') }}</h6>
            <p>If a door, window, or shutter becomes difficult to operate, don't force it. Check for obstructions in tracks, inspect seals, and contact our support team if the issue persists.</p>
          </div>
        </div>
        <div class="tip-item">
          <div class="tip-num">4</div>
          <div class="tip-content">
            <h6>{{ __('frontend.static.pages_maintenance_guide.keep_documentation_handy') }}</h6>
            <p>Save your product manuals, warranty certificates, and maintenance records. They contain model-specific care instructions and will be useful for future servicing or warranty claims.</p>
          </div>
        </div>
        <div class="tip-item">
          <div class="tip-num">5</div>
          <div class="tip-content">
            <h6>{{ __('frontend.static.pages_maintenance_guide.schedule_professional_servicing') }}</h6>
            <p>While regular DIY care is essential, we recommend a professional inspection every 2 years to keep motorised systems, seals, and structural fittings in optimal condition.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="page-content">@if($page?->content){!! $page->content !!}@endif</div>

<section class="mt-cta">
  <div class="container">
    <h2>{{ __('frontend.static.pages_maintenance_guide.need_help_with_maintenance') }}</h2>
    <p>{{ __('frontend.static.pages_maintenance_guide.our_support_team_is_ready_to_assist_with') }}</p>
    <a href="{{ route('contact') }}" class="btn-cta"><i class="fa-solid fa-headset"></i> {{ __('frontend.static.pages_maintenance_guide.contact_support') }}</a>
  </div>
</section>
@endsection
