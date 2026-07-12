{{--
  Full-screen homepage book CTA with parallax background.
--}}
@php
    $bookBgFile = optional($setting)->book_cta_background_image
        ?? optional($setting)->home_background_image
        ?? optional($setting)->home_header_image
        ?? null;
    $bookBgUrl = $bookBgFile
        ? asset('storage/images/site/' . ltrim($bookBgFile, '/'))
        : ((\App\Models\PageHeader::resolve('default')['image_url'] ?? null)
            ?: asset('assets/img/bg/breadcumb-bg-1.jpg'));
    $wa = $whatsappUrl ?? null;
@endphp

<section class="mt-book-parallax" id="book-now" aria-labelledby="mt-book-parallax-title">
    <div class="mt-book-parallax__bg"
         style="background-image: url('{{ $bookBgUrl }}');"
         data-parallax-bg
         aria-hidden="true"></div>
    <div class="mt-book-parallax__veil" aria-hidden="true"></div>
    <div class="mt-book-parallax__scrim" aria-hidden="true"></div>

    <div class="container mt-book-parallax__content">
        <h2 id="mt-book-parallax-title" class="mt-book-parallax__title">Book your car</h2>
        <p class="mt-book-parallax__caption">Self-drive or with a professional driver — clear daily rates across Rwanda.</p>
        <div class="mt-book-parallax__actions">
            <a href="{{ route('showCars') }}" class="th-btn btn-kdr-primary mt-book-parallax__btn">Book your car</a>
            @if($wa)
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="th-btn btn-kdr-outline mt-book-parallax__btn-ghost">WhatsApp us</a>
            @endif
            <p class="mt-book-parallax__aside mb-0">
                Own a similar vehicle?
                <a href="{{ route('listYourCar') }}">List your car with us</a>
            </p>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    var section = document.querySelector('.mt-book-parallax');
    var bg = section && section.querySelector('[data-parallax-bg]');
    if (!bg || !section || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var ticking = false;
    function updateParallax() {
        var box = section.getBoundingClientRect();
        var vh = window.innerHeight || 1;
        if (box.bottom < 0 || box.top > vh) {
            bg.style.transform = 'translate3d(0, 0, 0) scale(1.15)';
            ticking = false;
            return;
        }
        var progress = (vh - box.top) / (vh + box.height);
        var offset = (progress - 0.5) * 140;
        bg.style.transform = 'translate3d(0, ' + offset.toFixed(2) + 'px, 0) scale(1.15)';
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }, { passive: true });
    window.addEventListener('resize', updateParallax, { passive: true });
    updateParallax();
})();
</script>
@endpush
