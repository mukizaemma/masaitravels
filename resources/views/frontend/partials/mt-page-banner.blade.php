{{--
  Page banner with optional background image.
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
    $hasImage = filled($header['image_url']);
    $actionsHtml = $actionsHtml ?? null;
@endphp

<section class="mt-page-banner {{ $hasImage ? 'mt-page-banner--has-image' : 'mt-page-banner--plain' }}"
         @if($hasImage) style="--mt-banner-image: url('{{ $header['image_url'] }}');" @endif
         aria-label="{{ $header['title'] ?? 'Page header' }}">
    @if($hasImage)
    <div class="mt-page-banner__media" aria-hidden="true"></div>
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
