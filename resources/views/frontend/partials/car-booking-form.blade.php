@php
    $rentalPackages = $rentalPackages ?? [];
    $hasRent = count($rentalPackages) > 0;
    $defaultType = old('booking_type', $hasRent ? 'rent' : 'view_car');
    $channelService = app(\App\Services\SubmissionChannelService::class);
    $bookingChannels = $channelService->availableChannels($setting ?? null, 'car_booking');
    $hasBookingChannels = count($bookingChannels) > 0;
    $bookingFormLayout = $bookingFormLayout ?? 'modal';
    $isInline = $bookingFormLayout === 'inline';
@endphp

@if($isInline)
<aside class="mt-book-panel" id="mt-car-book" aria-labelledby="mtCarBookTitle">
    <div class="mt-book-panel__head">
        <p class="mt-book-panel__eyebrow mb-1">Reserve this vehicle</p>
        <h2 class="mt-book-panel__title" id="mtCarBookTitle">Book {{ $car->name }}</h2>
        <p class="mt-book-panel__lead mb-0">Pick a rate, choose dates, and submit — confirmation lands in your inbox.</p>
    </div>
@else
<div class="modal fade" id="carBookingModal" tabindex="-1" aria-labelledby="carBookingModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable kdr-modal-landscape">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title" id="carBookingModalLabel">Book {{ $car->name }}</h5>
                    <p class="text-muted small mb-0">Select a package and dates. Enter your email and we’ll send automatic confirmation when you submit.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
@endif

            <form action="{{ route('reservations.car') }}" method="POST" id="carBookingForm"
                  class="kdr-channel-form kdr-car-booking d-flex flex-column flex-grow-1 {{ $isInline ? 'mt-book-panel__form' : '' }}"
                  data-packages='@json($rentalPackages)'
                  data-kdr-has-channels="{{ $hasBookingChannels ? '1' : '0' }}">
                @csrf
                <input type="hidden" name="car_id" value="{{ $car->id }}">
                <input type="hidden" name="rental_duration" id="rental_duration" value="{{ old('rental_duration') }}">
                <input type="hidden" name="with_driver" id="with_driver" value="{{ old('with_driver') }}">

                <div class="{{ $isInline ? 'mt-book-panel__body' : 'modal-body pt-2' }}">
                    @if(! $isInline && session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($hasRent)
                    <div class="mt-book-mode" role="tablist" aria-label="Booking type">
                        <button type="button" class="mt-book-mode__btn {{ $defaultType === 'rent' ? 'is-active' : '' }}"
                                data-booking-type="rent" aria-selected="{{ $defaultType === 'rent' ? 'true' : 'false' }}">
                            Book rental
                        </button>
                        <button type="button" class="mt-book-mode__btn {{ $defaultType === 'view_car' ? 'is-active' : '' }}"
                                data-booking-type="view_car" aria-selected="{{ $defaultType === 'view_car' ? 'true' : 'false' }}">
                            Request viewing
                        </button>
                    </div>
                    @endif

                    <input type="hidden" name="booking_type" id="booking_type" value="{{ $defaultType }}">

                    <div class="kdr-car-booking__panel" data-panel="rent" @if($defaultType !== 'rent') hidden @endif>
                        @if(!$hasRent)
                            <div class="alert alert-warning mb-0">
                                Rental pricing is not set for this vehicle. Please contact us by phone or email on this page.
                            </div>
                        @else
                            <ol class="mt-book-steps kdr-car-booking__steps mb-3" aria-label="Booking steps">
                                <li class="mt-book-steps__item kdr-car-booking__step is-active" data-step-indicator="1">
                                    <span class="mt-book-steps__num">1</span>
                                    <span class="mt-book-steps__label">Package</span>
                                </li>
                                <li class="mt-book-steps__item kdr-car-booking__step" data-step-indicator="2">
                                    <span class="mt-book-steps__num">2</span>
                                    <span class="mt-book-steps__label">Dates</span>
                                </li>
                                <li class="mt-book-steps__item kdr-car-booking__step" data-step-indicator="3">
                                    <span class="mt-book-steps__num">3</span>
                                    <span class="mt-book-steps__label">Details</span>
                                </li>
                                <li class="mt-book-steps__item kdr-car-booking__step" data-step-indicator="4">
                                    <span class="mt-book-steps__num">4</span>
                                    <span class="mt-book-steps__label">Confirm</span>
                                </li>
                            </ol>

                            <div class="kdr-car-booking__step-pane is-active" data-step="1">
                                <p class="mt-book-step-title">Choose how you want to hire <span class="text-danger">*</span></p>
                                <div class="kdr-package-grid mb-2 {{ $isInline ? 'kdr-package-grid--stack' : '' }}">
                                    @foreach($rentalPackages as $index => $package)
                                    <label class="kdr-package-card">
                                        <input type="radio" name="rental_package" value="{{ $package['key'] }}"
                                               data-duration="{{ $package['rental_duration'] }}"
                                               data-with-driver="{{ $package['with_driver'] ? '1' : '0' }}"
                                               data-label="{{ $package['label'] }}"
                                               data-price="{{ $package['price_formatted'] }}"
                                               @checked(old('rental_package', $rentalPackages[0]['key'] ?? null) === $package['key']) required>
                                        <span class="kdr-package-card__body">
                                            <span class="kdr-package-card__top">
                                                <span class="kdr-package-card__title">{{ $package['label'] }}</span>
                                                <span class="kdr-package-card__check" aria-hidden="true"><i class="fas fa-check"></i></span>
                                            </span>
                                            <span class="kdr-package-card__price">{{ $package['price_formatted'] }}</span>
                                            <span class="kdr-package-card__hint">
                                                {{ $package['with_driver'] ? 'Professional driver included' : 'Self-drive' }}
                                                · {{ ucfirst($package['rental_duration'] ?? 'day') }} rate
                                            </span>
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('rental_package')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kdr-car-booking__step-pane" data-step="2" hidden>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label">Pickup date <span class="text-danger">*</span></label>
                                        <input type="date" name="pickup_date" id="pickup_date" class="form-control" data-panel-field
                                               min="{{ date('Y-m-d') }}" value="{{ old('pickup_date') }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Pickup time</label>
                                        <input type="time" name="pickup_time" id="pickup_time" class="form-control" data-panel-field
                                               value="{{ old('pickup_time', '09:00') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Return date <span class="text-danger">*</span></label>
                                        <input type="date" name="dropoff_date" id="dropoff_date" class="form-control" data-panel-field
                                               min="{{ date('Y-m-d') }}" value="{{ old('dropoff_date') }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Return time</label>
                                        <input type="time" name="dropoff_time" id="dropoff_time" class="form-control" data-panel-field
                                               value="{{ old('dropoff_time', '18:00') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pickup location</label>
                                        <input type="text" name="pickup_location" class="form-control" data-panel-field
                                               value="{{ old('pickup_location') }}" placeholder="e.g. Kigali Airport">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Return location</label>
                                        <input type="text" name="dropoff_location" class="form-control" data-panel-field
                                               value="{{ old('dropoff_location') }}" placeholder="Same as pickup or other">
                                    </div>
                                    <div class="col-12">
                                        <p id="rental_period_summary" class="small text-muted mb-0 kdr-car-booking__period-summary" aria-live="polite"></p>
                                        <p class="small text-muted mb-0 mt-1"><i class="fa fa-info-circle me-1"></i> Rental days end at midnight unless extended by agreement.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="kdr-car-booking__step-pane" data-step="3" hidden>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Full name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" data-panel-field required
                                               value="{{ auth()->check() ? auth()->user()->name : old('name') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control" data-panel-field required
                                               value="{{ old('phone') }}" placeholder="+250 7XX XXX XXX">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" data-panel-field required
                                               value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                                               placeholder="you@email.com">
                                        <p class="form-text small mb-0">We’ll email your booking number and availability updates here.</p>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Your address</label>
                                        <input type="text" name="full_address" class="form-control" data-panel-field
                                               value="{{ old('full_address') }}" placeholder="Home or hotel address">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Additional request</label>
                                        <textarea name="additional_request" class="form-control" rows="2" data-panel-field
                                                  placeholder="Child seat, extra driver, etc.">{{ old('additional_request') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="kdr-car-booking__step-pane" data-step="4" hidden>
                                <div class="kdr-car-booking__summary kdr-card p-3 mb-3" id="carBookingSummary" aria-live="polite">
                                    <p class="small text-muted mb-2">Review your booking request</p>
                                    <dl class="kdr-car-booking__summary-list mb-0"></dl>
                                </div>
                                <p class="small text-muted mb-0">
                                    <i class="fa fa-envelope me-1"></i>
                                    You’ll get an automatic email confirmation. We then confirm fleet availability by email.
                                </p>
                            </div>

                            <div class="d-flex justify-content-between gap-2 mt-3 kdr-car-booking__nav">
                                <button type="button" class="btn btn-outline-secondary kdr-car-booking__prev" hidden>Back</button>
                                <button type="button" class="btn btn-primary th-btn btn-kdr-primary kdr-car-booking__next flex-grow-1">Continue</button>
                            </div>
                        @endif
                    </div>

                    <div class="kdr-car-booking__panel" data-panel="view_car" @if($defaultType !== 'view_car') hidden @endif>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Full name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" data-panel-field
                                       value="{{ auth()->check() ? auth()->user()->name : old('name') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" data-panel-field required
                                       value="{{ old('phone') }}" placeholder="+250 7XX XXX XXX">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" data-panel-field required
                                       value="{{ auth()->check() ? auth()->user()->email : old('email') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Preferred date <span class="text-danger">*</span></label>
                                <input type="date" name="preferred_date" id="preferred_date" class="form-control" data-panel-field
                                       min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Preferred time</label>
                                <input type="time" name="preferred_time" id="preferred_time" class="form-control" data-panel-field
                                       value="{{ old('preferred_time') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="additional_request" class="form-control" rows="2" data-panel-field>{{ old('additional_request') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="{{ $isInline ? 'mt-book-panel__footer' : 'modal-footer kdr-modal-footer--stacked flex-column align-items-stretch' }}">
                    <div class="kdr-car-booking__channels" data-channels-footer @if($defaultType === 'rent' && $hasRent) hidden @endif>
                        @include('frontend.partials.kdr-submission-channels', ['channelContext' => 'car_booking'])
                    </div>
                    <div class="{{ $isInline ? 'd-grid' : 'kdr-modal-footer__actions d-flex gap-2 justify-content-end' }}">
                        @unless($isInline)
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        @endunless
                        <button type="submit" class="btn btn-primary th-btn btn-kdr-primary kdr-car-booking__submit w-100"
                                @disabled(! $hasBookingChannels)>
                            <i class="fa fa-check me-2"></i>Submit booking request
                        </button>
                    </div>
                </div>
            </form>

@if($isInline)
</aside>
@else
        </div>
    </div>
</div>
@endif
