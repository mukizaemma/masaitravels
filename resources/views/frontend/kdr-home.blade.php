@extends('layouts.frontbase')

@section('content')
@php
    $wa = (optional($setting)->whatsapp_enabled ?? true) && (optional($setting)->whatsapp ?? optional($setting)->phone)
        ? 'https://wa.me/' . preg_replace('/\D+/', '', optional($setting)->whatsapp ?? optional($setting)->phone)
        : null;
    $defaultHeroTitle = optional($setting)->tagline ?? 'Premium Cars. Black-Tie Service.';
    $defaultHeroSubtitle = 'Kia Sorento SUVs — self-drive or with driver. Clear daily rates; negotiate long-term hire.';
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
                <p class="text-muted mb-0">Pick a package, choose dates, and submit your booking — we’ll confirm availability by email.</p>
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

@include('frontend.partials.mt-home-trust', ['setting' => $setting ?? null])

<section class="py-5" id="book-now">
    <div class="container">
        <div class="mt-book-cta">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="mt-book-cta__eyebrow mb-2">Ready to go?</p>
                    <h2 class="h3 mb-2 text-white">Book your car in a few steps</h2>
                    <p class="mb-0 opacity-75">Choose a vehicle, select self-drive or with driver, pick your dates, and submit. We’ll email you a confirmation and verify that the fleet is available for your trip.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-column flex-sm-row flex-lg-column gap-2 align-items-lg-end">
                    <a href="{{ route('showCars') }}" class="th-btn btn-kdr-primary">Browse &amp; book</a>
                    @if($wa)
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="th-btn btn-kdr-outline">WhatsApp us</a>
                    @endif
                </div>
            </div>
            <p class="mt-book-cta__aside mb-0 mt-3">
                Own a similar vehicle?
                <a href="{{ route('listYourCar') }}">List your car with us</a>
            </p>
        </div>
    </div>
</section>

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
        if (!media) return;
        el.style.height = media.offsetHeight + 'px';
    }

    function restartKenBurns(swiper) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var slides = el.querySelectorAll('.kdr-hero-visual__frame img');
        slides.forEach(function (img) {
            img.classList.remove('mt-hero-kenburns-run');
            img.style.animation = 'none';
        });
        var active = swiper.slides[swiper.activeIndex];
        if (!active) return;
        var img = active.querySelector('.kdr-hero-visual__frame img');
        if (!img) return;
        void img.offsetWidth;
        img.style.animation = '';
        img.classList.add('mt-hero-kenburns-run');
    }

    var slideCount = el.querySelectorAll('.swiper-slide').length;
    var swiper = new Swiper(el, {
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 1200,
        loop: slideCount > 1,
        autoplay: slideCount > 1 ? { delay: 6500, disableOnInteraction: false } : false,
        pagination: slideCount > 1 && el.querySelector('.kdr-hero-visual__pagination') ? {
            el: el.querySelector('.kdr-hero-visual__pagination'),
            clickable: true
        } : false,
        navigation: slideCount > 1 ? {
            nextEl: el.querySelector('.kdr-hero-visual__nav--next'),
            prevEl: el.querySelector('.kdr-hero-visual__nav--prev')
        } : false,
        on: {
            init: function () { restartKenBurns(this); },
            slideChangeTransitionStart: function () { restartKenBurns(this); }
        }
    });

    syncHeroSliderHeight();
    window.addEventListener('resize', syncHeroSliderHeight, { passive: true });
});
</script>
@endpush
