{{--
  Page banner with optional full-screen background image.
  Usage:
  @include('frontend.partials.mt-page-banner', [
      'pageKey' => 'fleet',
      'fallbackEyebrow' => '...',
      'fallbackTitle' => '...',
      'fallbackCaption' => '...',
      'actionsHtml' => optional HTML for right-side buttons,
  ])
--}}
@php
    $pageKey = $pageKey ?? 'default';
    $header = \App\Models\PageHeader::resolve($pageKey, [
        'eyebrow' => $fallbackEyebrow ?? null,
        'title' => $fallbackTitle ?? null,
        'caption' => $fallbackCaption ?? null,
    ]);
    if (empty($header['image_url']) && ! empty($fallbackImageUrl)) {
        $header['image_url'] = $fallbackImageUrl;
    }
    $hasImage = filled($header['image_url']);
    $actionsHtml = $actionsHtml ?? null;
@endphp

<section class="mt-page-banner {{ $hasImage ? 'mt-page-banner--has-image' : 'mt-page-banner--plain' }}"
         @if($hasImage) style="--mt-banner-image: url('{{ $header['image_url'] }}');" @endif
         aria-label="{{ $header['title'] ?? 'Page header' }}">
    @if($hasImage)
    <div class="mt-page-banner__media" data-parallax-bg aria-hidden="true"></div>
    <div class="mt-page-banner__veil" aria-hidden="true"></div>
    @endif
    <div class="container mt-page-banner__inner">
        <div class="row align-items-end g-3 g-lg-4">
            <div class="{{ $actionsHtml || ($header['cta_label'] && $header['cta_url']) ? 'col-lg-8' : 'col-12' }}">
                @if($header['eyebrow'])
                <p class="mt-page-banner__eyebrow mb-2">{{ $header['eyebrow'] }}</p>
                @endif
                @if($header['title'])
                <h1 class="mt-page-banner__title">{{ $header['title'] }}</h1>
                @endif
                @if($header['caption'])
                <p class="mt-page-banner__caption mb-0">{{ $header['caption'] }}</p>
                @endif
            </div>
            @if($actionsHtml || ($header['cta_label'] && $header['cta_url']))
            <div class="col-lg-4 text-lg-end mt-page-banner__actions">
                @if($actionsHtml)
                    {!! $actionsHtml !!}
                @elseif($header['cta_label'] && $header['cta_url'])
                    <a href="{{ $header['cta_url'] }}" class="th-btn btn-kdr-primary">{{ $header['cta_label'] }}</a>
                @endif
            </div>
            @endif
        </div>
    </div>
</section>

@once
@push('scripts')
<script>
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var banners = document.querySelectorAll('.mt-page-banner--has-image');
    if (!banners.length) return;

    var items = [];
    banners.forEach(function (section) {
        var bg = section.querySelector('[data-parallax-bg]');
        if (bg) items.push({ section: section, bg: bg });
    });
    if (!items.length) return;

    var ticking = false;
    function update() {
        var vh = window.innerHeight || 1;
        items.forEach(function (item) {
            var box = item.section.getBoundingClientRect();
            if (box.bottom < 0 || box.top > vh) {
                item.bg.style.transform = 'translate3d(0, 0, 0) scale(1.12)';
                return;
            }
            var progress = (vh - box.top) / (vh + box.height);
            var offset = (progress - 0.5) * 120;
            item.bg.style.transform = 'translate3d(0, ' + offset.toFixed(2) + 'px, 0) scale(1.12)';
        });
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
})();
</script>
@endpush
@endonce
