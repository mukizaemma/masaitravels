{{--
  Full-bleed cinematic hero — image fills the viewport; copy is headline + CTAs only.
--}}
@php
    $heroSlides = ($heroSlides ?? collect())->filter(fn ($s) => filled($s->image));
    $intro = $hireIntro ?? null;
    $useIntro = $intro && ($intro->is_active ?? false);

    $eyebrow = $useIntro && $intro->eyebrow ? $intro->eyebrow : (optional($setting)->company ?? 'Masai Business Travels');
    $headline = $useIntro && $intro->headline
        ? $intro->headline
        : ($defaultHeroTitle ?? optional($setting)->tagline ?? 'Premium car rentals in Kigali');

    $ctaPrimaryLabel = $useIntro ? $intro->cta_primary_label : 'Browse our fleet';
    $ctaPrimaryUrl = $useIntro ? $intro->ctaPrimaryHref() : route('showCars');
    $ctaSecondaryLabel = $useIntro && $intro->cta_secondary_label
        ? $intro->cta_secondary_label
        : 'Contact us';
    $ctaSecondaryUrl = $useIntro && $intro->ctaSecondaryHref()
        ? $intro->ctaSecondaryHref()
        : route('contact');

    $headlineHtml = e($headline);
    if (preg_match('/^(.*\b)(to us\.?)$/iu', trim($headline), $m)) {
        $headlineHtml = e(trim($m[1])) . '<span class="kdr-hero-split__title-accent">' . e($m[2]) . '</span>';
    } elseif (preg_match('/^(.*\byour\s+)(.+)$/iu', $headline, $m)) {
        $headlineHtml = e($m[1]) . '<span class="kdr-hero-split__title-accent">' . e($m[2]) . '</span>';
    } elseif (preg_match('/\s/u', trim($headline))) {
        $words = preg_split('/\s+/u', trim($headline));
        if (count($words) >= 3) {
            $accent = array_splice($words, -2);
            $headlineHtml = e(implode(' ', $words)) . ' <span class="kdr-hero-split__title-accent">' . e(implode(' ', $accent)) . '</span>';
        }
    }

    $fleetCount = (int) ($fleetCount ?? 0);
    $heroFromPrice = $heroFromPrice ?? null;
@endphp

<section class="kdr-hero-split mt-hero-cinematic mt-hero-cinematic--fullscreen" aria-label="Welcome">
    <div class="mt-hero-cinematic__media" aria-hidden="true">
        @include('frontend.partials.kdr-hero-slider-visual', [
            'heroSlides' => $heroSlides,
            'fleetCount' => $fleetCount,
            'heroFromPrice' => $heroFromPrice,
            'setting' => $setting ?? null,
            'variant' => 'cinematic',
        ])
    </div>
    <div class="mt-hero-cinematic__veil" aria-hidden="true"></div>

    <div class="container mt-hero-cinematic__inner">
        <div class="mt-hero-cinematic__copy kdr-hero-split__copy">
            <span class="kdr-hero-split__eyebrow">{{ $eyebrow }}</span>
            <h1 class="kdr-hero-split__title">{!! $headlineHtml !!}</h1>

            <div class="kdr-hero-split__actions">
                <a href="{{ $ctaPrimaryUrl }}" class="kdr-hero-btn kdr-hero-btn--primary">
                    <i class="fas fa-car" aria-hidden="true"></i>
                    <span>{{ $ctaPrimaryLabel }}</span>
                    <i class="fas fa-arrow-right kdr-hero-btn__arrow" aria-hidden="true"></i>
                </a>
                <a href="{{ $ctaSecondaryUrl }}" class="kdr-hero-btn kdr-hero-btn--ghost">
                    <span>{{ $ctaSecondaryLabel }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
