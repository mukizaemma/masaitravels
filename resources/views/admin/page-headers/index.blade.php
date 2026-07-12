@extends('layouts.adminBase')

@section('content')
@include('admin.includes.sidebar')

<div class="content">
    @include('admin.includes.navbar')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">Page header images</h6>
                    <p class="text-muted small mb-0">
                        Set a banner image and caption per page. If a page has no image, the
                        <strong>Default</strong> header image is used.
                    </p>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:120px">Preview</th>
                            <th>Page</th>
                            <th>Title / caption</th>
                            <th>Status</th>
                            <th class="text-center" style="width:100px">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($headers as $header)
                        @php
                            $meta = $catalog[$header->page_key] ?? [];
                            $isDefault = $header->page_key === \App\Models\PageHeader::KEY_DEFAULT;
                        @endphp
                        <tr>
                            <td>
                                @if($header->imageUrl())
                                    <img src="{{ $header->imageUrl() }}" alt="" class="rounded" style="width:100px;height:56px;object-fit:cover;">
                                @else
                                    <span class="badge bg-secondary">{{ $isDefault ? 'Add default' : 'Uses default' }}</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $header->label ?: ($meta['label'] ?? $header->page_key) }}</strong>
                                <div class="small text-muted"><code>{{ $header->page_key }}</code></div>
                                @if($isDefault)
                                    <span class="badge bg-warning text-dark mt-1">Fallback for all pages</span>
                                @endif
                            </td>
                            <td>
                                <div class="small text-muted">{{ $header->eyebrow ?: '—' }}</div>
                                <div>{{ $header->title ?: ($meta['title'] ?? '—') }}</div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($header->caption ?: ($meta['caption'] ?? ''), 80) }}</div>
                            </td>
                            <td>
                                @if($header->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.page-headers.edit', $header) }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.includes.footer')
@endsection
