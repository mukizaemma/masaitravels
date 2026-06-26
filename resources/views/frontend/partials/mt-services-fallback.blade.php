@php
    $fallbackServices = [
        [
            'icon' => 'fa-car-side',
            'title' => 'Self-drive car rental',
            'excerpt' => 'Premium SUVs with clear daily rates — pick up in Kigali or at the airport.',
            'url' => route('showCars'),
            'cta' => 'Browse fleet',
        ],
        [
            'icon' => 'fa-user-tie',
            'title' => 'Car with professional driver',
            'excerpt' => 'Experienced chauffeurs for business, events, and comfortable city travel.',
            'url' => route('showCars', ['driver' => 'with_driver']),
            'cta' => 'View options',
        ],
        [
            'icon' => 'fa-plane-arrival',
            'title' => 'Airport & city transfers',
            'excerpt' => 'Meet-and-greet at KGL, hotel pickups, and reliable transfers across Rwanda.',
            'url' => route('contact'),
            'cta' => 'Book transfer',
        ],
        [
            'icon' => 'fa-briefcase',
            'title' => 'Corporate & executive travel',
            'excerpt' => 'Dedicated vehicles and billing for companies, NGOs, and delegations.',
            'url' => route('contact'),
            'cta' => 'Talk to us',
        ],
        [
            'icon' => 'fa-calendar-alt',
            'title' => 'Long-term fleet hire',
            'excerpt' => 'Weekly and monthly packages with negotiated rates for extended stays.',
            'url' => route('contact'),
            'cta' => 'Get a quote',
        ],
        [
            'icon' => 'fa-handshake',
            'title' => 'List your car with us',
            'excerpt' => 'Car owners and drivers — share your vehicle and reach premium clients.',
            'url' => route('listYourProperty'),
            'cta' => 'List your car',
        ],
    ];
@endphp

<div class="row g-4">
    @foreach($fallbackServices as $service)
    <div class="col-md-6 col-lg-4">
        <article class="kdr-service-card mt-service-card h-100">
            <div class="kdr-service-card__media">
                <div class="kdr-service-card__icon-fallback">
                    <i class="fas {{ $service['icon'] }}"></i>
                </div>
            </div>
            <div class="kdr-service-card__body">
                <h2 class="h5 kdr-service-card__title">{{ $service['title'] }}</h2>
                <p class="kdr-service-card__excerpt mb-3">{{ $service['excerpt'] }}</p>
                <a href="{{ $service['url'] }}" class="th-btn btn-kdr-primary btn-sm">{{ $service['cta'] }}</a>
            </div>
        </article>
    </div>
    @endforeach
</div>
