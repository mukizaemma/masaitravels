<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PageHeader extends Model
{
    protected $fillable = [
        'page_key',
        'label',
        'eyebrow',
        'title',
        'caption',
        'image',
        'cta_label',
        'cta_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const KEY_DEFAULT = 'default';

    /**
     * Pages that can have a configurable header banner.
     *
     * @return array<string, array{label: string, eyebrow?: string, title: string, caption: string}>
     */
    public static function catalog(): array
    {
        return [
            self::KEY_DEFAULT => [
                'label' => 'Default (fallback for all pages)',
                'eyebrow' => 'Masai Business Travels',
                'title' => 'Premium car hire in Rwanda',
                'caption' => 'Self-drive or with a professional driver — clear daily rates.',
            ],
            'fleet' => [
                'label' => 'Our Fleet',
                'eyebrow' => 'Our fleet',
                'title' => 'Premium cars for every journey',
                'caption' => 'Kia Sorento SUVs and executive vehicles — self-drive or with a professional driver.',
            ],
            'about' => [
                'label' => 'About Us',
                'eyebrow' => 'About us',
                'title' => 'About Masai Business Travels',
                'caption' => "Rwanda's trusted car rental partner in Kigali.",
            ],
            'contact' => [
                'label' => 'Contact',
                'eyebrow' => 'Get in touch',
                'title' => 'Contact us',
                'caption' => 'Book a car, request a quote, or list your vehicle — we respond quickly.',
            ],
            'faq' => [
                'label' => 'FAQ',
                'eyebrow' => 'Help centre',
                'title' => 'Frequently Asked Questions',
                'caption' => 'Answers about renting, bookings, and our fleet in Rwanda.',
            ],
            'services' => [
                'label' => 'Services',
                'eyebrow' => 'Our services',
                'title' => 'Premium mobility across Rwanda',
                'caption' => 'Self-drive, chauffeur hire, airport transfers, and long-term packages.',
            ],
            'updates' => [
                'label' => 'Updates / Blog',
                'eyebrow' => 'Newsroom',
                'title' => 'Updates & news',
                'caption' => 'Tips, announcements, and news from our team.',
            ],
            'terms' => [
                'label' => 'Terms & Conditions',
                'eyebrow' => 'Policies',
                'title' => 'Terms & Conditions',
                'caption' => 'Rental policies for Masai Business Travels.',
            ],
            'reviews' => [
                'label' => 'Reviews',
                'eyebrow' => 'Google Reviews',
                'title' => 'What our customers say',
                'caption' => 'Trusted feedback from clients who hired with us.',
            ],
            'list_your_car' => [
                'label' => 'List your car',
                'eyebrow' => 'Partner programme',
                'title' => 'List your car with us',
                'caption' => 'Own a similar vehicle? Submit details and we may add it to our fleet.',
            ],
        ];
    }

    public function imageUrl(): ?string
    {
        if (! filled($this->image)) {
            return null;
        }

        $file = ltrim($this->image, '/');

        return asset('storage/images/page-headers/' . $file);
    }

    public function storagePath(): ?string
    {
        if (! filled($this->image)) {
            return null;
        }

        return 'public/images/page-headers/' . ltrim($this->image, '/');
    }

    /**
     * Resolve display data for a page, falling back to the default header image/caption.
     *
     * @param  array{eyebrow?: string, title?: string, caption?: string}  $fallbacks
     * @return array{eyebrow: ?string, title: ?string, caption: ?string, image_url: ?string, cta_label: ?string, cta_url: ?string, page_key: string}
     */
    public static function resolve(string $pageKey, array $fallbacks = []): array
    {
        $catalog = self::catalog();
        $meta = $catalog[$pageKey] ?? ['label' => $pageKey, 'title' => null, 'caption' => null, 'eyebrow' => null];

        $page = null;
        $default = null;

        if (Schema::hasTable('page_headers')) {
            $page = static::query()
                ->where('page_key', $pageKey)
                ->where('is_active', true)
                ->first();

            $default = static::query()
                ->where('page_key', self::KEY_DEFAULT)
                ->where('is_active', true)
                ->first();
        }

        $imageUrl = $page?->imageUrl() ?: $default?->imageUrl();

        return [
            'page_key' => $pageKey,
            'eyebrow' => filled($page?->eyebrow)
                ? $page->eyebrow
                : ($fallbacks['eyebrow'] ?? $meta['eyebrow'] ?? null),
            'title' => filled($page?->title)
                ? $page->title
                : ($fallbacks['title'] ?? $meta['title'] ?? null),
            'caption' => filled($page?->caption)
                ? $page->caption
                : ($fallbacks['caption'] ?? $default?->caption ?? $meta['caption'] ?? null),
            'image_url' => $imageUrl,
            'cta_label' => $page?->cta_label,
            'cta_url' => $page?->cta_url,
        ];
    }

    public static function ensureCatalogRows(): void
    {
        if (! Schema::hasTable('page_headers')) {
            return;
        }

        $order = 0;
        foreach (self::catalog() as $key => $meta) {
            static::query()->firstOrCreate(
                ['page_key' => $key],
                [
                    'label' => $meta['label'],
                    'eyebrow' => $meta['eyebrow'] ?? null,
                    'title' => $key === self::KEY_DEFAULT ? null : ($meta['title'] ?? null),
                    'caption' => $meta['caption'] ?? null,
                    'is_active' => true,
                    'sort_order' => $order++,
                ]
            );
        }
    }
}
