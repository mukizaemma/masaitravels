@extends('layouts.frontbase')

@section('content')
@php
    $company = optional($setting)->company ?? 'Masai Business Travels';
    $channelService = app(\App\Services\SubmissionChannelService::class);
    $hasChannels = count($channelService->availableChannels($setting ?? null, 'contact')) > 0;
@endphp

<section class="mt-contact-page py-4 py-lg-5">
    <div class="container">
        <div class="mt-page-hero kdr-cars-hero mb-4 mb-lg-5">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <p class="mt-section-head__eyebrow mb-2">Get in touch</p>
                    <h1 class="kdr-cars-hero__title">Contact {{ $company }}</h1>
                    <p class="kdr-cars-hero__lead mb-0">
                        Book a car, request a quote, or list your vehicle — reach us on WhatsApp or email.
                        We respond quickly during business hours and monitor messages 24/7.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('showCars') }}" class="th-btn btn-kdr-primary">
                        <i class="fas fa-car me-2"></i>Browse fleet
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 mb-lg-5">
            <div class="col-md-4">
                <article class="mt-contact-card h-100">
                    <span class="mt-contact-card__icon" aria-hidden="true"><i class="fas fa-phone"></i></span>
                    <h2 class="mt-contact-card__title">Phone</h2>
                    @if(optional($setting)->phone)
                    <p class="mt-contact-card__text mb-0">
                        <a href="tel:{{ preg_replace('/\s+/', '', $setting->phone) }}">{{ $setting->phone }}</a>
                    </p>
                    @else
                    <p class="mt-contact-card__text mb-0">Call us for immediate assistance.</p>
                    @endif
                </article>
            </div>
            <div class="col-md-4">
                <article class="mt-contact-card h-100">
                    <span class="mt-contact-card__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                    <h2 class="mt-contact-card__title">Email</h2>
                    @if(optional($setting)->email)
                    <p class="mt-contact-card__text mb-0">
                        <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                    </p>
                    @else
                    <p class="mt-contact-card__text mb-0">Send us your enquiry anytime.</p>
                    @endif
                </article>
            </div>
            <div class="col-md-4">
                <article class="mt-contact-card h-100">
                    <span class="mt-contact-card__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                    <h2 class="mt-contact-card__title">Location</h2>
                    <p class="mt-contact-card__text mb-0">{{ optional($setting)->address ?? 'Kigali, Rwanda' }}</p>
                </article>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if(session('success'))
                <div class="alert alert-success mt-contact-alert">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger mt-contact-alert">
                    <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
                @endif

                @if($hasChannels)
                <form action="{{ route('enquiries.store') }}" method="POST"
                      class="mt-contact-form kdr-enquiry-form kdr-channel-form"
                      data-kdr-has-channels="{{ $hasChannels ? '1' : '0' }}">
                    @csrf
                    <input type="hidden" name="form_type" value="contact">
                    <div class="hp-field" aria-hidden="true" style="position:absolute;left:-9999px;height:0;overflow:hidden;">
                        <label for="website_url">Leave blank</label>
                        <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <h2 class="mt-contact-form__title">Send a message</h2>
                    <p class="mt-contact-form__lead">Choose WhatsApp or email — we use our verified contact details only.</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name *</label>
                            <input type="text" name="names" class="form-control" value="{{ old('names') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+250 7XX XXX XXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Topic *</label>
                            <select name="subject" class="form-select" required>
                                <option value="">Select topic</option>
                                <option value="Car rental enquiry" @selected(old('subject') == 'Car rental enquiry')>Car rental</option>
                                <option value="List my car" @selected(old('subject') == 'List my car' || old('subject') == 'List my property')>List my car</option>
                                <option value="General enquiry" @selected(old('subject') == 'General enquiry')>General enquiry</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            @include('frontend.partials.kdr-submission-channels', ['channelContext' => 'contact'])
                        </div>
                        <div class="col-12">
                            <button type="submit" class="th-btn btn-kdr-primary">Submit enquiry</button>
                        </div>
                    </div>
                </form>
                @else
                <div class="mt-contact-notice">
                    <i class="fas fa-info-circle me-2"></i>
                    Please contact us by phone or email using the details above.
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
