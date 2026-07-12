<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Car;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $static = [
            ['route' => 'home', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['route' => 'showCars', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['route' => 'services.index', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'about', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'faq', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'contact', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'blogs', 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['route' => 'reviews.index', 'changefreq' => 'weekly', 'priority' => '0.6'],
            ['route' => 'listYourCar', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['route' => 'terms', 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        foreach ($static as $item) {
            try {
                $urls[] = [
                    'loc' => route($item['route']),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => $item['changefreq'],
                    'priority' => $item['priority'],
                ];
            } catch (\Throwable $e) {
                // skip missing routes
            }
        }

        try {
            Car::query()
                ->where('status', 'available')
                ->whereNotNull('slug')
                ->orderByDesc('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Car $car) use (&$urls) {
                    $urls[] = [
                        'loc' => route('carDetails', $car->slug),
                        'lastmod' => optional($car->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                });
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            Blog::query()
                ->where('status', 'Published')
                ->whereNotNull('slug')
                ->orderByDesc('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Blog $blog) use (&$urls) {
                    $urls[] = [
                        'loc' => route('singleBlog', $blog->slug),
                        'lastmod' => optional($blog->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.6',
                    ];
                });
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            Service::query()
                ->active()
                ->whereNotNull('slug')
                ->ordered()
                ->get(['slug', 'updated_at'])
                ->each(function (Service $service) use (&$urls) {
                    $urls[] = [
                        'loc' => route('services.show', $service->slug),
                        'lastmod' => optional($service->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];
                });
        } catch (\Throwable $e) {
            // services table may differ
        }

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $sitemap = url('/sitemap.xml');
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /dashboard',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /password',
            'Disallow: /email',
            '',
            'Sitemap: ' . $sitemap,
            '',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
