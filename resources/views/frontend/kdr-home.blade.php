@extends('layouts.frontbase')

@section('content')
@php
    $wa = (optional($setting)->whatsapp_enabled ?? true) && (optional($setting)->whatsapp ?? optional($setting)->phone)
        ? 'https://wa.me/' . preg_replace('/\D+/', '', optional($setting)->whatsapp ?? optional($setting)->phone)
        : null;
    $defaultHeroTitle = optional($setting)->tagline ?? 'Premium Cars. Black-Tie Service.';
    $defaultHeroSubtitle = 'Kia Sorento SUVs — self-drive or with driver. Clear daily rates; negotiate long-term hire.';
    $company = optional($setting)->company ?? 'Masai Business Travels';
@endphp

@include('frontend.partials.kdr-hero-composite', [
    'heroSlides' => $slides ?? collect(),
    'defaultHeroTitle' => $defaultHeroTitle,
    'defaultHeroSubtitle' => $defaultHeroSubtitle,
    'hireIntro' => $hireIntro ?? null,
    'hireScenarios' => $hireScenarios ?? collect(),
    'setting' => $setting ?? null,
    'fleetCount' => $fleetCount ?? 0,
    'heroFromPrice' => $heroFromPrice ?? null,
    'whatsappUrl' => $wa,
])

@include('frontend.partials.kdr-home-marketing-band', [
    'hireIntro' => $hireIntro ?? null,
    'hireScenarios' => $hireScenarios ?? collect(),
    'googleReviews' => $googleReviews ?? [],
])

<section class="mt-home-fleet py-5" id="featured-rentals">
    <div class="container">
        <div class="mt-section-head">
            <div>
                <p class="mt-section-head__eyebrow">Our fleet</p>
                <h2 class="kdr-section-title mb-2">Choose your ride</h2>
                <p class="text-muted mb-0">Three ways to hire the same premium Kia Sorento — pick what suits your trip.</p>
            </div>
            <a href="{{ route('showCars') }}" class="th-btn btn-kdr-primary btn-sm d-none d-md-inline-flex">View all</a>
        </div>

        <div class="row g-4 mt-2">
            @forelse($featuredCars->take(3) as $index => $car)
            <div class="col-md-6 col-lg-4">
                @include('frontend.partials.car_card', [
                    'car' => $car,
                    'rentalPeriod' => 'day',
                    'imageFocus' => ['center', 'left center', 'right center'][$index % 3],
                ])
            </div>
            @empty
            <div class="col-12">
                <div class="kdr-empty-state text-center py-5">
                    <p class="text-muted mb-3">Vehicles are being prepared for our fleet.</p>
                    <a href="{{ route('contact') }}" class="th-btn btn-kdr-primary">Contact us</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="{{ route('showCars') }}" class="th-btn btn-kdr-primary btn-sm">View all cars</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="mt-partner-cta">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="mt-partner-cta__eyebrow mb-2">Partner programme</p>
                    <h2 class="h3 mb-2 text-white">Own a similar vehicle?</h2>
                    <p class="mb-0 opacity-75">Drivers and car owners — submit your vehicle details. If it meets our standards, we may add it to the {{ $company }} fleet.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('listYourCar') }}" class="th-btn btn-kdr-primary">List your car</a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.partials.mt-home-trust', ['setting' => $setting ?? null])

@if($wa)
<a href="{{ $wa }}" target="_blank" class="kdr-whatsapp-float" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('kdrHeroVisualSlider');
    if (!el || typeof Swiper === 'undefined') return;

    function syncHeroSliderHeight() {
        var media = el.closest('.mt-hero-cinematic__media') || el.closest('.kdr-hero-split__media-col');
        if (media && window.innerWidth >= 992) {
            el.style.height = media.offsetHeight + 'px';
        } else {
            el.style.height = media ? media.offsetHeight + 'px' : '';
        }
    }

    var slideCount = el.querySelectorAll('.swiper-slide').length;
    new Swiper(el, {
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 900,
        loop: slideCount > 1,
        autoplay: slideCount > 1 ? { delay: 7000, disableOnInteraction: false } : false,
        pagination: slideCount > 1 && el.querySelector('.kdr-hero-visual__pagination') ? {
            el: el.querySelector('.kdr-hero-visual__pagination'),
            clickable: true
        } : false,
        navigation: slideCount > 1 ? {
            nextEl: el.querySelector('.kdr-hero-visual__nav--next'),
            prevEl: el.querySelector('.kdr-hero-visual__nav--prev')
        } : false
    });

    syncHeroSliderHeight();
    window.addEventListener('resize', syncHeroSliderHeight, { passive: true });
});
</script>
@endpush
