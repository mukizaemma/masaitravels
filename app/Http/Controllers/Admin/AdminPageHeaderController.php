<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageHeader;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPageHeaderController extends Controller
{
    public function index(): View
    {
        PageHeader::ensureCatalogRows();

        $headers = PageHeader::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.page-headers.index', [
            'headers' => $headers,
            'setting' => Setting::first(),
            'catalog' => PageHeader::catalog(),
        ]);
    }

    public function edit(PageHeader $pageHeader): View
    {
        $catalog = PageHeader::catalog();
        $meta = $catalog[$pageHeader->page_key] ?? ['label' => $pageHeader->page_key];

        return view('admin.page-headers.edit', [
            'header' => $pageHeader,
            'meta' => $meta,
            'setting' => Setting::first(),
            'isDefault' => $pageHeader->page_key === PageHeader::KEY_DEFAULT,
        ]);
    }

    public function update(Request $request, PageHeader $pageHeader): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => 'nullable|string|max:120',
            'title' => 'nullable|string|max:180',
            'caption' => 'nullable|string|max:500',
            'cta_label' => 'nullable|string|max:80',
            'cta_url' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'remove_image' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->boolean('remove_image') && $pageHeader->image) {
            if ($pageHeader->storagePath()) {
                Storage::delete($pageHeader->storagePath());
            }
            $pageHeader->image = null;
        }

        if ($request->hasFile('image')) {
            if ($pageHeader->storagePath()) {
                Storage::delete($pageHeader->storagePath());
            }
            $pageHeader->image = storeOptimizedImage($request->file('image'), 'public/images/page-headers');
        }

        $pageHeader->eyebrow = $data['eyebrow'] ?? null;
        $pageHeader->title = $data['title'] ?? null;
        $pageHeader->caption = $data['caption'] ?? null;
        $pageHeader->cta_label = $data['cta_label'] ?? null;
        $pageHeader->cta_url = $data['cta_url'] ?? null;
        $pageHeader->is_active = $request->boolean('is_active', true);
        $pageHeader->save();

        return redirect()
            ->route('admin.page-headers.index')
            ->with('success', 'Page header updated for “' . ($pageHeader->label ?: $pageHeader->page_key) . '”.');
    }
}
