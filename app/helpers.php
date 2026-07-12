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
