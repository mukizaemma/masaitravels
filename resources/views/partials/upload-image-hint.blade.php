{{-- Show before any image file input --}}
@php
    $hint = $hint ?? \App\Services\ImageUploadService::hintText();
@endphp
<div class="alert alert-light border mb-2 py-2 px-3 small mt-upload-hint" role="note">
    <i class="fa fa-info-circle me-1 text-warning" aria-hidden="true"></i>
    <strong>Image upload:</strong> {{ $hint }}
</div>
