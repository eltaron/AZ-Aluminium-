@extends('layouts.app')

@section('title', ($page?->meta_title ?: 'FAQ') . ' | AZ Aluminium')
@section('meta_description', $page->meta_description ?? 'Frequently asked questions about AZ Aluminium products, services, quotes, installation, and warranties.')

@push('styles')
<style>
.faq-header-section {
    background: linear-gradient(135deg, var(--primary-blue) 0%, #0d122b 100%);
    padding: 100px 0 60px;
    color: white;
    position: relative;
    overflow: hidden;
}
.faq-header-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: radial-gradient(#ffffff0a 1px, transparent 0);
    background-size: 30px 30px;
    pointer-events: none;
}
.faq-header-section .breadcrumb-custom {
    font-size: 14px;
    letter-spacing: 1px;
    margin-bottom: 30px;
}
.faq-header-section .breadcrumb-custom a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: 0.3s;
}
.faq-header-section .breadcrumb-custom a:hover {
    color: #fff;
}
.faq-header-section .breadcrumb-custom span {
    color: #fff;
    font-weight: 600;
}
.faq-header-section h1 {
    font-size: 48px;
    font-weight: 700;
    line-height: 1.1;
}
.faq-header-section .header-accent-txt {
    position: absolute;
    right: -20px;
    top: 20px;
    font-size: 150px;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.03);
    line-height: 1;
    pointer-events: none;
    user-select: none;
    letter-spacing: 10px;
}
.faq-content-section {
    padding: 80px 0;
    background: #fff;
}
.faq-content-section .content-wrapper {
    max-width: 860px;
    margin: 0 auto;
}
.faq-category {
    margin-bottom: 50px;
}
.faq-category:last-child {
    margin-bottom: 0;
}
.faq-category h2 {
    font-size: 22px;
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f1f4f9;
    display: flex;
    align-items: center;
    gap: 12px;
}
.faq-category h2 i {
    color: var(--cta-orange);
    font-size: 20px;
}
.faq-item {
    border: 1px solid #edf2f7;
    border-radius: 14px;
    margin-bottom: 12px;
    overflow: hidden;
    transition: 0.3s;
}
.faq-item:hover {
    border-color: #e2e8f0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}
.faq-question {
    width: 100%;
    background: none;
    border: none;
    padding: 18px 22px;
    text-align: left;
    font-size: 15px;
    font-weight: 600;
    color: var(--primary-blue);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    cursor: pointer;
    transition: 0.3s;
}
.faq-question:hover {
    background: #f8fafc;
}
.faq-question .faq-toggle {
    min-width: 28px;
    height: 28px;
    background: #f1f4f9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: var(--cta-orange);
    transition: 0.4s;
}
.faq-question.active .faq-toggle {
    background: var(--cta-orange);
    color: #fff;
    transform: rotate(180deg);
}
.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.3s ease;
    padding: 0 22px;
}
.faq-answer.open {
    max-height: 500px;
    padding: 0 22px 18px;
}
.faq-answer p {
    font-size: 14px;
    color: var(--header-gray);
    line-height: 1.8;
    margin-bottom: 0;
}
.faq-answer a {
    color: var(--cta-orange);
    font-weight: 600;
    text-decoration: none;
}
.faq-answer a:hover {
    text-decoration: underline;
}
.faq-cta-box {
    text-align: center;
    background: #f8fafc;
    padding: 50px 30px;
    border-radius: 20px;
    margin-top: 60px;
    border: 1px solid #edf2f7;
}
.faq-cta-box h4 {
    font-weight: 700;
    color: var(--primary-blue);
    margin-bottom: 10px;
}
.faq-cta-box p {
    color: var(--header-gray);
    margin-bottom: 25px;
}
@media (max-width: 991px) {
    .faq-header-section {
        padding: 80px 0 50px;
    }
    .faq-header-section h1 {
        font-size: 34px;
    }
    .faq-header-section .header-accent-txt {
        font-size: 80px;
        right: -10px;
        top: 40px;
    }
    .faq-content-section {
        padding: 50px 0;
    }
    .faq-category h2 {
        font-size: 20px;
    }
    .faq-question {
        font-size: 14px;
        padding: 15px 18px;
    }
}
</style>
@endpush

@section('content')
<!-- Header Section -->
<section class="faq-header-section">
    <div class="header-accent-txt">FAQ</div>
    <div class="container px-lg-5">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">{{ __('frontend.nav.home') }}</a> / <span>{{ __('frontend.faq.title') }}</span>
        </div>
        <h1>
            {{ __('frontend.faq.title') }}
        </h1>
        <p class="opacity-75 mt-3 fs-5" style="max-width: 600px">
            {{ __('frontend.faq.hero_desc') }}
        </p>
    </div>
</section>

{!! $page->content ?? '' !!}

<!-- FAQ Content -->
<section class="faq-content-section">
    <div class="container px-lg-5">
        <div class="content-wrapper">
            @forelse($faqs as $category => $categoryFaqs)
            <div class="faq-category">
                <h2><i class="fa-solid fa-boxes-stacked"></i> {{ Lang::has('categories.faq.' . ($category ?: 'general')) ? __('categories.faq.' . ($category ?: 'general')) : Str::headline($category) }}</h2>
                @foreach($categoryFaqs as $faq)
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        {{ $faq->question }}
                        <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>{{ $faq->answer }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @empty
            <div class="faq-category">
                <h2><i class="fa-solid fa-boxes-stacked"></i> {{ __('frontend.static.pages_faq.products_systems') }}</h2>
                <div class="faq-item"><button class="faq-question" onclick="toggleFaq(this)">What products does AZ Aluminium offer?<span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></button><div class="faq-answer"><p>We specialize in premium aluminium solutions including bioclimatic pergolas, winter gardens, sliding glass walls, garage doors, and custom facade systems.</p></div></div>
                <div class="faq-item"><button class="faq-question" onclick="toggleFaq(this)">Are your products energy-efficient?<span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></button><div class="faq-answer"><p>Yes. Our aluminium systems feature thermal breaks, energy-efficient glazing options, and smart louver designs.</p></div></div>
            </div>
            @endforelse

            <div class="faq-cta-box">
                <h4>{{ __('frontend.static.pages_faq.still_have_a_question') }}</h4>
                <p>{{ __('frontend.static.pages_faq.we_re_here_to_help_reach_out_to_us_and') }}</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-quote px-5 py-3">
                        {{ __('frontend.static.pages_faq.contact_us') }} <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                    <a href="{{ \App\Support\Homepage::whatsappUrl() ?? 'https://wa.me/31642035804' }}" target="_blank" class="btn btn-quote px-5 py-3" style="background: #25d366; border-radius: 50px">
                        <i class="fa-brands fa-whatsapp me-2"></i> {{ __('frontend.static.pages_faq.whatsapp_us') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const isOpen = answer.classList.contains("open");
    document.querySelectorAll(".faq-answer.open").forEach((a) => {
        a.classList.remove("open");
        a.previousElementSibling.classList.remove("active");
    });
    if (!isOpen) {
        answer.classList.add("open");
        btn.classList.add("active");
    }
}
</script>
@endpush
