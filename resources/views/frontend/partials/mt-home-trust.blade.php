@php
    $company = optional($setting)->company ?? 'Masai Business Travels';
    $items = [
        ['icon' => 'fa-gem', 'title' => 'Premium fleet', 'text' => 'Spacious SUVs maintained to a high standard.'],
        ['icon' => 'fa-tag', 'title' => 'Clear pricing', 'text' => 'Daily rates published upfront — negotiate for long hire.'],
        ['icon' => 'fa-whatsapp', 'title' => 'Fast booking', 'text' => 'Reserve via WhatsApp or email in minutes.'],
        ['icon' => 'fa-shield-alt', 'title' => 'Trusted service', 'text' => 'Professional drivers and reliable vehicles.'],
    ];
@endphp

<section class="mt-home-trust py-5" aria-labelledby="mt-home-trust-title">
    <div class="container">
        <div class="text-center mb-4">
            <h2 id="mt-home-trust-title" class="kdr-section-title mb-2">Built for comfort &amp; confidence</h2>
            <p class="text-muted mb-0">Premium fleet, clear rates, and fast support in Kigali.</p>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach($items as $item)
            <div class="col-6 col-lg-3">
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
