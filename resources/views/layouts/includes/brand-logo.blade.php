@php
    $brandLogoUrl = $brandLogoUrl ?? null;
    if (! $brandLogoUrl) {
        $stored = optional($setting)->logo ?? '';
        if ($stored) {
            $storedFile = ltrim($stored, '/');
            if (file_exists(public_path('storage/images/' . $storedFile))) {
                $brandLogoUrl = asset('storage/images/' . $storedFile);
            }
        }
        if (! $brandLogoUrl && file_exists(public_path('assets/img/masai/logo.png'))) {
            $brandLogoUrl = asset('assets/img/masai/logo.png');
        }
    }
    $brandLogoAlt = optional($setting)->company ?? 'Masai Business Travels';
    $brandLogoClass = trim('mt-brand-logo__img ' . ($brandLogoClass ?? ''));
    $brandLogoLinkClass = trim('mt-brand-logo__link ' . ($brandLogoLinkClass ?? ''));
@endphp
@if($brandLogoUrl)
<a href="{{ route('home') }}" class="{{ $brandLogoLinkClass }}">
    <img src="{{ $brandLogoUrl }}" alt="{{ $brandLogoAlt }}" class="{{ $brandLogoClass }}" @if(!empty($brandLogoWidth)) width="{{ $brandLogoWidth }}" @endif loading="eager">
</a>
@else
<a href="{{ route('home') }}" class="{{ $brandLogoLinkClass }} mt-brand-logo__text">{{ $brandLogoAlt }}</a>
@endif
