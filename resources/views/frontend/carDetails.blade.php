@extends('layouts.frontbase')

@section('title', $car->name . ' — ' . (optional($setting)->company ?? 'Masai Business Travels'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($car->description ?? ($car->name . ' car hire in Rwanda. Clear daily rates.')), 160))
@section('meta_image', $car->image ? asset('storage/images/cars/' . ltrim($car->image, '/')) : '')
@section('canonical', route('carDetails', $car->slug))

@section('content')
@php
    $galleryImages = collect();
    if ($car->image) {
        $galleryImages->push(asset('storage/images/cars/' . $car->image));
    }
    if ($images && $images->count() > 0) {
        foreach ($images as $carImage) {
            if ($carImage->image && ! $galleryImages->contains(asset('storage/images/cars/' . $carImage->image))) {
                $galleryImages->push(asset('storage/images/cars/' . $carImage->image));
            }
        }
    }
    $galleryUrls = $galleryImages->values()->all();
    $rentalPackages = $rentalPackages ?? app(\App\Services\CarRentalPackageService::class)->packagesFor($car);

    $metaParts = array_filter([
        $car->model,
        $car->fuel_type,
        $car->transmission,
        $car->seats ? $car->seats . ' seats' : null,
    ]);
    $metaLine = implode(' · ', $metaParts);

    $leadPrice = null;
    $leadPeriod = null;
    if ($car->price_per_day > 0) {
        $leadPrice = formatRwf($car->price_per_day);
        $leadPeriod = 'day';
    } elseif ($car->price_per_week > 0) {
        $leadPrice = formatRwf($car->price_per_week);
        $leadPeriod = 'week';
    } elseif ($car->price_per_month > 0) {
        $leadPrice = formatRwf($car->price_per_month);
        $leadPeriod = 'month';
    }
@endphp

<section class="kdr-car-detail py-4 py-lg-5">
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            @if(session('booking_number'))
                <div class="mt-2 small">
                    Booking reference: <strong>#{{ session('booking_number') }}</strong>
                    @if(session('customer_email_sent'))
                        · Confirmation email sent
                    @endif
                </div>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        {{-- Gallery + summary (same row) --}}
        <div class="row g-4 g-xl-5 align-items-start kdr-car-detail__hero">
            <div class="col-lg-7">
                @include('frontend.partials.kdr-car-detail-gallery', [
                    'galleryImages' => $galleryUrls,
                    'carName' => $car->name,
                ])
            </div>

            <div class="col-lg-5">
                <div class="kdr-car-detail__panel">
                    @if($car->brand)
                    <span class="kdr-car-detail__brand">{{ $car->brand }}</span>
                    @endif
                    <h1 class="kdr-car-detail__title">{{ $car->name }}</h1>
                    @if($metaLine)
                    <p class="kdr-car-detail__meta">{{ $metaLine }}</p>
                    @endif

                    @if($leadPrice)
                    <div class="kdr-car-detail__price">
                        <span class="kdr-car-detail__price-value">{{ $leadPrice }}</span>
                        <span class="kdr-car-detail__price-unit">/ {{ $leadPeriod }}</span>
                    </div>
                    @endif

                    @if(count($rentalPackages) > 0)
                    <ul class="kdr-car-detail__rates list-unstyled">
                        @foreach($rentalPackages as $package)
                        <li>
                            <span>{{ $package['label'] }}</span>
                            <strong>{{ $package['price_formatted'] }}</strong>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <div class="kdr-car-detail__status">
                        <span class="kdr-car-detail__status-badge kdr-car-detail__status-badge--{{ $car->status }}">
                            {{ ucfirst($car->status) }}
                        </span>
                        @if($car->driver_available || $car->self_drive)
                        <span class="kdr-car-detail__hire-type">
                            @if($car->driver_available && $car->self_drive)
                                Self-drive or chauffeur
                            @elseif($car->driver_available)
                                With driver
                            @else
                                Self-drive
                            @endif
                        </span>
                        @endif
                    </div>

                    <a href="#mt-car-book" class="th-btn btn-kdr-primary w-100 kdr-car-detail__book js-scroll-to-book">
                        <i class="fas fa-calendar-check me-2" aria-hidden="true"></i>Book now
                    </a>
                </div>
            </div>
        </div>

        {{-- About + sticky booking form --}}
        <div class="row g-4 g-xl-5 mt-1 align-items-start kdr-car-detail__content">
            <div class="col-lg-7">
                @if(filled($car->description))
                <div class="kdr-car-detail__block">
                    <h2 class="kdr-car-detail__heading">About this vehicle</h2>
                    <div class="kdr-car-detail__prose kdr-rich-text">
                        {!! strip_tags($car->description, '<p><br><ul><ol><li><strong><em><b><i><a><h2><h3><h4><span>') !!}
                    </div>
                </div>
                @endif

                <div class="kdr-car-detail__block">
                    <h2 class="kdr-car-detail__heading">Specifications</h2>
                    <div class="row g-3 kdr-car-detail__specs">
                        @if($car->model)
                        <div class="col-sm-6">
                            <div class="kdr-car-detail__spec">
                                <i class="fas fa-car" aria-hidden="true"></i>
                                <div>
                                    <span class="kdr-car-detail__spec-label">Model</span>
                                    <span class="kdr-car-detail__spec-value">{{ $car->model }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($car->fuel_type)
                        <div class="col-sm-6">
                            <div class="kdr-car-detail__spec">
                                <i class="fas fa-gas-pump" aria-hidden="true"></i>
                                <div>
                                    <span class="kdr-car-detail__spec-label">Fuel</span>
                                    <span class="kdr-car-detail__spec-value">{{ $car->fuel_type }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($car->transmission)
                        <div class="col-sm-6">
                            <div class="kdr-car-detail__spec">
                                <i class="fas fa-cogs" aria-hidden="true"></i>
                                <div>
                                    <span class="kdr-car-detail__spec-label">Transmission</span>
                                    <span class="kdr-car-detail__spec-value">{{ $car->transmission }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($car->seats)
                        <div class="col-sm-6">
                            <div class="kdr-car-detail__spec">
                                <i class="fas fa-users" aria-hidden="true"></i>
                                <div>
                                    <span class="kdr-car-detail__spec-label">Seats</span>
                                    <span class="kdr-car-detail__spec-value">{{ $car->seats }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="kdr-car-detail__trust-row">
                    <div class="kdr-car-detail__trust-item">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <span>Email confirmation on submit</span>
                    </div>
                    <div class="kdr-car-detail__trust-item">
                        <i class="fas fa-car-side" aria-hidden="true"></i>
                        <span>Fleet availability checked by our team</span>
                    </div>
                    <div class="kdr-car-detail__trust-item">
                        <i class="fas fa-tag" aria-hidden="true"></i>
                        <span>Clear RWF daily rates</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                @include('frontend.partials.car-booking-form', [
                    'rentalPackages' => $rentalPackages,
                    'bookingFormLayout' => 'inline',
                ])
            </div>
        </div>

        @if($allCars->isNotEmpty())
        <div class="kdr-car-detail__related mt-5 pt-4">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <h2 class="kdr-section-title mb-0">You may also like</h2>
                <a href="{{ route('showCars') }}" class="th-btn btn-kdr-outline-dark btn-sm">View all fleet</a>
            </div>
            <div class="row g-4">
                @foreach($allCars->take(3) as $r)
                <div class="col-md-6 col-lg-4">
                    @include('frontend.partials.car_card', ['car' => $r, 'rentalPeriod' => 'day'])
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/kdr-car-booking.js') }}" defer></script>
<script src="{{ asset('assets/js/mt-car-availability.js') }}" defer></script>
<script src="{{ asset('assets/js/kdr-car-gallery.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-scroll-to-book').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.getElementById('mt-car-book');
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.setTimeout(function () {
                var focusEl = target.querySelector('input:not([type="hidden"]), button.kdr-car-booking__next');
                if (focusEl) focusEl.focus({ preventScroll: true });
            }, 450);
        });
    });

    @if($errors->any() || (session('error') && old('car_id') == $car->id))
    var bookPanel = document.getElementById('mt-car-book');
    if (bookPanel) {
        bookPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    @endif
});
</script>
@endpush
