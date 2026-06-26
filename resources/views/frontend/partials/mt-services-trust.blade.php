@php
    $company = optional($setting)->company ?? 'Masai Business Travels';
    $items = [
        ['icon' => 'fa-gem', 'title' => 'Premium fleet', 'text' => 'Kia Sorento SUVs and executive vehicles, maintained to a high standard.'],
        ['icon' => 'fa-tag', 'title' => 'Clear RWF rates', 'text' => 'Daily pricing published upfront — negotiate for long-term hire.'],
        ['icon' => 'fa-user-tie', 'title' => 'Driver or self-drive', 'text' => 'Professional chauffeur or flexible self-drive — your choice.'],
        ['icon' => 'fa-whatsapp', 'title' => 'Fast booking', 'text' => 'Reserve via WhatsApp or email — we respond quickly.'],
        ['icon' => 'fa-plane-arrival', 'title' => 'Airport pickup', 'text' => 'KGL meet-and-greet and city transfers across Rwanda.'],
        ['icon' => 'fa-shield-alt', 'title' => 'Trusted partner', 'text' => 'Reliable vehicles, clear terms, and personal support when you need it.'],
    ];
@endphp

<section class="mt-services-trust py-5" aria-labelledby="mt-services-trust-title">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5">
            <p class="mt-section-head__eyebrow">Why choose us</p>
            <h2 id="mt-services-trust-title" class="mt-services-trust__title">Why clients trust {{ $company }}</h2>
            <p class="mt-services-trust__lead mb-0">Rwanda's premium rental partner — reliable vehicles, clear terms, and personal support.</p>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach($items as $item)
            <div class="col-sm-6 col-lg-4">
                <article class="mt-trust-card h-100">
                    <span class="mt-trust-card__icon" aria-hidden="true"><i class="fas {{ $item['icon'] }}"></i></span>
                    <h3 class="mt-trust-card__title">{{ $item['title'] }}</h3>
                    <p class="mt-trust-card__text mb-0">{{ $item['text'] }}</p>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
