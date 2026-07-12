@extends('layouts.adminBase')

@section('content')
@include('admin.includes.sidebar')

<div class="content">
    @include('admin.includes.navbar')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">Edit page header — {{ $header->label ?: ($meta['label'] ?? $header->page_key) }}</h6>
                    <p class="text-muted small mb-0">
                        @if($isDefault)
                            This image/caption is used when a page has no header of its own.
                        @else
                            Leave the image empty to use the <strong>Default</strong> header image.
                        @endif
                    </p>
                </div>
                <a href="{{ route('admin.page-headers.index') }}" class="btn btn-secondary btn-sm">Back to list</a>
            </div>

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.page-headers.update', $header) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="mb-3">
                            <label class="form-label">Eyebrow (small label)</label>
                            <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $header->eyebrow) }}"
                                   placeholder="{{ $meta['eyebrow'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $header->title) }}"
                                   placeholder="{{ $meta['title'] ?? '' }}">
                            <small class="text-muted">Leave blank to use the page’s built-in title.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Caption</label>
                            <textarea name="caption" class="form-control" rows="3"
                                      placeholder="{{ $meta['caption'] ?? '' }}">{{ old('caption', $header->caption) }}</textarea>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">CTA button label</label>
                                <input type="text" name="cta_label" class="form-control" value="{{ old('cta_label', $header->cta_label) }}"
                                       placeholder="Optional e.g. Browse fleet">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">CTA button URL</label>
                                <input type="text" name="cta_url" class="form-control" value="{{ old('cta_url', $header->cta_url) }}"
                                       placeholder="/cars or full URL">
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                                   @checked(old('is_active', $header->is_active))>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        @include('partials.upload-image-hint')
                        <label class="form-label">Header image</label>
                        @if($header->imageUrl())
                        <div class="mb-2">
                            <img src="{{ $header->imageUrl() }}" alt="Current header" class="img-fluid rounded border" style="max-height:180px;object-fit:cover;width:100%;">
                        </div>
                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" name="remove_image" id="remove_image" value="1">
                            <label class="form-check-label" for="remove_image">Remove current image</label>
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small class="text-muted d-block mt-1">Recommended ~1600×600 px. Max stored size 700 KB.</small>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Save header</button>
                    <a href="{{ route('admin.page-headers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.includes.footer')
@endsection
