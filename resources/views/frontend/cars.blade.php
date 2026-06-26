@extends('layouts.frontbase')

@section('content')
@php
    $rentalPeriod = $rentalPeriod ?? request('rental_period', 'day');
    $company = optional($setting)->company ?? 'Masai Business Travels';
    $totalCars = $cars->total() ?? 0;
@endphp

<section class="kdr-cars-page mt-fleet-page py-4 py-lg-5">
    <div class="container">
        <div class="mt-page-hero kdr-cars-hero mb-4">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <p class="mt-section-head__eyebrow mb-2">Our fleet</p>
                    <h1 class="kdr-cars-hero__title">Premium cars for every journey</h1>
                    <p class="kdr-cars-hero__lead mb-0">
                        Kia Sorento SUVs and executive vehicles — self-drive or with a professional driver.
                        Clear daily rates · Long-term hire negotiated on request.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <button type="button" class="th-btn btn-kdr-primary" data-bs-toggle="modal" data-bs-target="#carRentalRequestModal">
                        <i class="fas fa-paper-plane me-2"></i>Request a quote
                    </button>
                </div>
            </div>
        </div>

        <div class="kdr-cars-filters mt-fleet-filters mb-4">
            <form id="carsFilterForm" method="get" action="{{ route('showCars') }}" class="kdr-cars-filters__form">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="filter_q">Search</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="filter_q" name="q" class="form-control" value="{{ request('q') }}" placeholder="Name, brand, keyword…">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label" for="filter_brand">Brand</label>
                        <select id="filter_brand" name="brand" class="form-select">
                            <option value="">All brands</option>
                            @foreach($filterOptions['brands'] ?? [] as $b)
                            <option value="{{ $b }}" @selected(request('brand') === $b)>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label" for="filter_driver">Driver</label>
                        <select id="filter_driver" name="driver" class="form-select">
                            <option value="">Any</option>
                            <option value="with_driver" @selected(request('driver') === 'with_driver')>With driver</option>
                            <option value="self_drive" @selected(request('driver') === 'self_drive')>Self-drive</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label" for="filter_rental_period">Rate period</label>
                        <select id="filter_rental_period" name="rental_period" class="form-select">
                            <option value="day" @selected($rentalPeriod === 'day')>Per day</option>
                            <option value="week" @selected($rentalPeriod === 'week')>Per week</option>
                            <option value="month" @selected($rentalPeriod === 'month')>Per month</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label" for="filter_orderby">Sort</label>
                        <select id="filter_orderby" name="orderby" class="form-select">
                            <option value="date" @selected(request('orderby', 'date') === 'date')>Newest</option>
                            <option value="price" @selected(request('orderby') === 'price')>Price ↑</option>
                            <option value="price-desc" @selected(request('orderby') === 'price-desc')>Price ↓</option>
                            <option value="name" @selected(request('orderby') === 'name')>Name A–Z</option>
                        </select>
                    </div>
                    <div class="col-lg-auto col-md-6 d-flex gap-2">
                        <button type="submit" class="th-btn btn-kdr-primary btn-sm">Apply</button>
                        <a href="{{ route('showCars') }}" class="th-btn btn-kdr-outline btn-sm">Clear</a>
                    </div>
                </div>
                <details class="mt-fleet-filters__more mt-3">
                    <summary class="small">More filters</summary>
                    <div class="row g-3 align-items-end mt-2">
                        <div class="col-md-4">
                            <label class="form-label" for="filter_model">Model</label>
                            <select id="filter_model" name="model" class="form-select">
                                <option value="">All models</option>
                                @foreach($filterOptions['models'] ?? [] as $m)
                                <option value="{{ $m }}" @selected(request('model') === $m)>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="filter_fuel_type">Fuel</label>
                            <select id="filter_fuel_type" name="fuel_type" class="form-select">
                                <option value="">Any</option>
                                <option value="included" @selected(request('fuel_type') === 'included')>Fuel included</option>
                                <option value="not_included" @selected(request('fuel_type') === 'not_included')>Fuel not included</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="filter_transmission">Transmission</label>
                            <select id="filter_transmission" name="transmission" class="form-select">
                                <option value="">Any</option>
                                @foreach($filterOptions['transmissions'] ?? [] as $t)
                                <option value="{{ $t }}" @selected(request('transmission') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </details>
            </form>
        </div>

        <div id="cars-results">
            @include('frontend.partials.cars_results', ['cars' => $cars, 'rentalPeriod' => $rentalPeriod])
        </div>
    </div>
</section>

@push('modals')
<div class="modal fade" id="carRentalRequestModal" tabindex="-1" aria-labelledby="carRentalRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered kdr-modal-landscape">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="carRentalRequestModalLabel">Request a car rental</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('enquiries.store') }}" method="POST" class="kdr-channel-form d-flex flex-column flex-grow-1 overflow-hidden">
                @csrf
                <input type="hidden" name="form_type" value="car_enquiry">
                <input type="hidden" name="subject" value="Car rental enquiry">
                <div class="hp-field" aria-hidden="true" style="position:absolute;left:-9999px;height:0;overflow:hidden;">
                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" name="names" class="form-control" value="{{ auth()->check() ? auth()->user()->name : old('names') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ auth()->check() ? auth()->user()->email : old('email') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+250 7XX XXX XXX" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Type of car <span class="text-danger">*</span></label>
                            <select name="car_type" class="form-select" required>
                                <option value="">Select type</option>
                                @foreach($filterOptions['models'] ?? [] as $m)
                                <option value="{{ $m }}" @selected(old('car_type') === $m)>{{ $m }}</option>
                                @endforeach
                                <option value="Not sure yet" @selected(old('car_type') === 'Not sure yet')>Not sure yet</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Number of people</label>
                            <input type="number" name="people" class="form-control" value="{{ old('people') }}" min="1" placeholder="Optional">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Preferred date</label>
                            <input type="date" name="rental_date" class="form-control" value="{{ old('rental_date') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Additional details <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Route, pickup location, timings…" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer kdr-modal-footer--stacked">
                    @include('frontend.partials.kdr-submission-channels', ['channelContext' => 'booking'])
                    <div class="kdr-modal-footer__actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-kdr-primary th-btn">Submit request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
(function () {
    const form = document.getElementById('carsFilterForm');
    const results = document.getElementById('cars-results');
    if (!form || !results) return;

    let debounceTimer;

    function buildUrl() {
        return new URL(form.action, window.location.origin);
    }

    function getFormParams() {
        return new URLSearchParams(new FormData(form));
    }

    async function fetchResults(pushState = true) {
        const url = buildUrl();
        const params = getFormParams();
        params.forEach((v, k) => {
            if (v) url.searchParams.set(k, v);
            else url.searchParams.delete(k);
        });
        url.searchParams.delete('page');

        results.style.opacity = '0.55';
        try {
            const res = await fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const json = await res.json();
            if (json.html) {
                results.innerHTML = json.html;
                bindPagination();
            }
            if (pushState) {
                window.history.pushState({}, '', url.toString());
            }
        } catch (e) {
            console.error(e);
        } finally {
            results.style.opacity = '1';
        }
    }

    function bindPagination() {
        results.querySelectorAll('.kdr-pagination a').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                const linkUrl = new URL(this.href);
                results.style.opacity = '0.55';
                fetch(linkUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(json => {
                    if (json.html) results.innerHTML = json.html;
                    bindPagination();
                    window.history.pushState({}, '', linkUrl.toString());
                })
                .finally(() => { results.style.opacity = '1'; });
            });
        });
    }

    form.querySelectorAll('select').forEach(function (el) {
        el.addEventListener('change', function () {
            fetchResults();
        });
    });

    const searchInput = form.querySelector('[name="q"]');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchResults(), 400);
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchResults();
    });

    window.addEventListener('popstate', function () {
        window.location.reload();
    });

    bindPagination();
})();
</script>
@endpush
@endsection
