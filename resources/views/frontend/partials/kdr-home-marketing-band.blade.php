@php
    $intro = $hireIntro ?? null;
    $pillars = ($hireScenarios ?? collect())->filter(fn ($s) => $s->is_active ?? true);
    $showSection = $intro && ($intro->is_active ?? true) && ($intro->show_on_hero ?? true) && $pillars->isNotEmpty();

    $sectionTitle = filled($intro->section_title ?? null)
        ? $intro->section_title
        : 'Black-label comfort for every journey';
    $sectionLead = filled($intro->section_lead ?? null)
        ? $intro->section_lead
        : 'Clear daily rates on the website. Long-term hire? We negotiate a fair deal.';
@endphp

@if($showSection)
<section class="kdr-marketing-band mt-services-band" aria-labelledby="kdrMarketingBandTitle">
    <div class="container">
        <div class="kdr-marketing-band__intro">
            <h2 id="kdrMarketingBandTitle" class="kdr-marketing-band__title">{{ $sectionTitle }}</h2>
            @if($sectionLead)
            <p class="kdr-marketing-band__lead">{{ $sectionLead }}</p>
            @endif
        </div>

        <ul class="kdr-marketing-band__grid mt-services-grid" role="list">
            @foreach($pillars as $pillar)
            <li class="kdr-marketing-band__item">
                <span class="kdr-marketing-band__icon" aria-hidden="true"><i class="{{ $pillar->iconClass() }}"></i></span>
                <div>
                    <h3 class="kdr-marketing-band__item-title">{{ $pillar->title }}</h3>
                    <p class="kdr-marketing-band__item-text">{{ $pillar->description }}</p>
                </div>
            </li>
            @endforeach
        </ul>

        @if(!empty($googleReviews['rating']))
        <p class="kdr-marketing-band__social-proof text-center mb-0">
            <i class="fab fa-google me-1"></i>
            Rated <strong>{{ number_format($googleReviews['rating'], 1) }}</strong> on Google
            @if(!empty($googleReviews['total']))
                · {{ number_format($googleReviews['total']) }}+ reviews
            @endif
            — <a href="{{ route('reviews.index') }}">Read reviews</a>
        </p>
        @endif
    </div>
</section>
@endif
