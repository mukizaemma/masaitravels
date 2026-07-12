@extends('layouts.frontbase')

@section('content')
<section class="kdr-services-page mt-services-page py-4 py-lg-5">
    <div class="container-fluid px-0">
        @include('frontend.partials.mt-page-banner', [
            'pageKey' => 'services',
            'fallbackEyebrow' => 'Our services',
            'fallbackTitle' => 'Premium mobility across Rwanda',
            'fallbackCaption' => 'Self-drive and chauffeur hire, airport transfers, corporate fleet solutions, and long-term packages — one trusted team for locals, visitors, and businesses.',
            'actionsHtml' => '<a href="' . e(route('contact')) . '" class="th-btn btn-kdr-primary"><i class="fas fa-comments me-2"></i>Talk to our team</a>',
        ])
    </div>
    <div class="container">

        @if($services->count() > 0)
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-md-6 col-lg-4">
                <article class="kdr-service-card mt-service-card h-100">
                    <a href="{{ route('services.show', $service->slug) }}" class="kdr-service-card__media">
                        @if($service->image && file_exists(storage_path('app/public/images/services/' . $service->image)))
                            <img src="{{ asset('storage/images/services/' . $service->image) }}" alt="{{ $service->title }}" loading="lazy">
                        @else
                            <div class="kdr-service-card__icon-fallback">
                                <i class="fas {{ $service->icon ?? 'fa-star' }}"></i>
                            </div>
                        @endif
                    </a>
                    <div class="kdr-service-card__body">
                        <p class="mt-service-card__type mb-1">{{ $service->serviceTypeLabel() }}</p>
                        <h2 class="h5 kdr-service-card__title">
                            <a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                        </h2>
                        <p class="kdr-service-card__excerpt mb-3">{{ $service->excerpt ?: Str::limit(strip_tags($service->description), 120) }}</p>
                        <a href="{{ route('services.show', $service->slug) }}" class="th-btn btn-kdr-primary btn-sm">Learn more</a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>

        @if($services->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $services->links('vendor.pagination.kdr') }}
        </div>
        @endif
        @else
            @include('frontend.partials.mt-services-fallback')
        @endif
    </div>
</section>

@include('frontend.partials.mt-services-trust')
@endsection
