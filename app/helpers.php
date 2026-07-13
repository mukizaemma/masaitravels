<?php

if (!function_exists('getCurrencySymbol')) {
    /**
     * Get currency symbol based on currency code
     *
     * @param string $currency Currency code (USD, EUR, GBP, etc.)
     * @return string Currency symbol
     */
    function getCurrencySymbol($currency = 'USD')
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'RWF' => 'Fr',
            'KES' => 'KSh',
            'UGX' => 'USh',
            'TZS' => 'TSh',
        ];
        
        return $symbols[$currency] ?? '$';
    }
}

if (!function_exists('formatUsd')) {
    /**
     * Format a numeric amount as US dollars (legacy helper).
     */
    function formatUsd($amount, int $decimals = 0): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return '$' . number_format((float) $amount, $decimals);
    }
}

if (!function_exists('formatRwf')) {
    /**
     * Format a numeric amount as Rwandan Francs (Masai default).
     */
    function formatRwf($amount, int $decimals = 0): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return number_format((float) $amount, $decimals) . ' RWF';
    }
}

if (!function_exists('formatMoney')) {
    /**
     * Site money formatter — RWF for Masai Business Travels fleet.
     */
    function formatMoney($amount, int $decimals = 0): string
    {
        return formatRwf($amount, $decimals);
    }
}

if (! function_exists('storeOptimizedImage')) {
    /**
     * Store an uploaded image with automatic resize when over 700 KB.
     *
     * @return string Basename of the stored file
     */
    function storeOptimizedImage(\Illuminate\Http\UploadedFile $file, string $directory): string
    {
        return app(\App\Services\ImageUploadService::class)->store($file, $directory);
    }
}

if (! function_exists('carImageUrl')) {
    /**
     * Public URL for a car cover/gallery basename, or a fallback if missing.
     */
    function carImageUrl(?string $basename, ?string $fallback = null): string
    {
        $basename = $basename ? ltrim($basename, '/') : null;

        if ($basename && is_file(storage_path('app/public/images/cars/' . $basename))) {
            return asset('storage/images/cars/' . $basename);
        }

        if ($fallback) {
            return $fallback;
        }

        if (is_file(public_path('assets/img/masai/fleet-showcase.png'))) {
            return asset('assets/img/masai/fleet-showcase.png');
        }

        return asset('assets/img/tour/tour_3_1.jpg');
    }
}

if (! function_exists('deleteUnusedCarImage')) {
    /**
     * Delete a car image file only when no car or gallery row still references it.
     */
    function deleteUnusedCarImage(?string $basename, ?int $exceptCarId = null, ?int $exceptGalleryId = null): void
    {
        $basename = $basename ? ltrim($basename, '/') : null;
        if (! $basename) {
            return;
        }

        $carsQuery = \App\Models\Car::where('image', $basename);
        if ($exceptCarId) {
            $carsQuery->where('id', '!=', $exceptCarId);
        }

        $galleryQuery = \App\Models\Carimage::where('image', $basename);
        if ($exceptGalleryId) {
            $galleryQuery->where('id', '!=', $exceptGalleryId);
        }

        if ($carsQuery->exists() || $galleryQuery->exists()) {
            return;
        }

        \Illuminate\Support\Facades\Storage::delete('public/images/cars/' . $basename);
    }
}
