<div class="kdr-cars-results mt-fleet-results">
    <div class="mt-fleet-results__head mb-4">
        <p class="mb-0">
            <span class="mt-fleet-results__count">{{ $cars->total() }}</span>
            {{ Str::plural('vehicle', $cars->total()) }} available
        </p>
    </div>

    @if($cars->count() > 0)
        <div class="row g-4">
            @foreach($cars as $index => $car)
            <div class="col-md-6 col-xl-4">
                @include('frontend.partials.car_card', [
                    'car' => $car,
                    'rentalPeriod' => $rentalPeriod ?? request('rental_period', 'day'),
                    'imageFocus' => ['42% center', '30% center', '55% center'][$index % 3],
                ])
            </div>
            @endforeach
        </div>

        @if($cars->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $cars->links('vendor.pagination.kdr') }}
        </div>
        @endif
    @else
        <div class="kdr-empty-state mt-fleet-empty text-center py-5">
            <i class="fas fa-car-side fa-3x mb-3"></i>
            <h4 class="h5">No vehicles match your filters</h4>
            <p class="text-muted mb-3">Try adjusting your search or <a href="{{ route('showCars') }}">clear all filters</a>.</p>
        </div>
    @endif
</div>
