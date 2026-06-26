@php
    $heroSlides = ($heroSlides ?? collect())->filter(fn ($s) => filled($s->image));
    $slideCount = max(1, $heroSlides->count());
    $fleetCount = (int) ($fleetCount ?? 0);
    $heroFromPrice = $heroFromPrice ?? null;
    $variant = $variant ?? 'card';
    $isCinematic = $variant === 'cinematic';
    $defaultFleet = file_exists(public_path('assets/img/masai/fleet-showcase.png'))
        ? asset('assets/img/masai/fleet-showcase.png')
        : null;
    $company = optional($setting ?? null)->company ?? 'Masai Business Travels';
@endphp

<div class="kdr-hero-visual {{ $isCinematic ? 'kdr-hero-visual--cinematic' : 'kdr-hero-visual--fill' }}" aria-label="Fleet gallery" @if($isCinematic) aria-hidden="true" @endif>
    @if(! $isCinematic)
    <div class="kdr-hero-visual__glow" aria-hidden="true"></div>
    @endif

    <div class="swiper kdr-hero-visual-swiper" id="kdrHeroVisualSlider">
        <div class="swiper-wrapper">
            @forelse($heroSlides as $slide)
            <div class="swiper-slide">
                <div class="kdr-hero-visual__frame">
                    <img src="{{ $slide->imageUrl() }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                    @if(! $isCinematic)
                    <div class="kdr-hero-visual__shade" aria-hidden="true"></div>
                    @endif
                </div>
            </div>
            @empty
            <div class="swiper-slide">
                <div class="kdr-hero-visual__frame">
                    @if($defaultFleet)
                    <img src="{{ $defaultFleet }}" alt="" loading="eager">
                    @else
                    <div class="kdr-hero-visual__frame kdr-hero-visual__frame--default" role="img" aria-label="Fleet"></div>
                    @endif
                    @if(! $isCinematic)
                    <div class="kdr-hero-visual__shade" aria-hidden="true"></div>
                    @endif
                </div>
            </div>
            @endforelse
        </div>
        @if($slideCount > 1 && ! $isCinematic)
        <div class="swiper-pagination kdr-hero-visual__pagination"></div>
        <button type="button" class="kdr-hero-visual__nav kdr-hero-visual__nav--prev swiper-button-prev" aria-label="Previous image">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="kdr-hero-visual__nav kdr-hero-visual__nav--next swiper-button-next" aria-label="Next image">
            <i class="fas fa-chevron-right"></i>
        </button>
        @endif
    </div>

    @if(! $isCinematic)
    <div class="kdr-hero-visual__badges">
        @if($fleetCount > 0)
        <span class="kdr-hero-visual__badge kdr-hero-visual__badge--fleet">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            {{ $fleetCount }} {{ $fleetCount === 1 ? 'vehicle' : 'vehicles' }} ready to hire
        </span>
        @endif
        @if($heroFromPrice)
        <span class="kdr-hero-visual__badge kdr-hero-visual__badge--price">
            From {{ formatRwf($heroFromPrice) }}<span class="kdr-hero-visual__badge-unit">/day</span>
        </span>
        @endif
    </div>
    @endif
</div>
