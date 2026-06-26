<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MasaiCarFleetSeeder extends Seeder
{
    public function run(): void
    {
        $addedBy = User::query()->orderBy('id')->value('id');

        if (! $addedBy) {
            $this->command->error('No users found. Run UsersSeeder first.');

            return;
        }

        $fleetImage = base_path('assets/intare_films_4_-36f586ec-3824-4288-b091-f1da94128cd8.png');
        if (! File::exists($fleetImage)) {
            $fleetImage = public_path('assets/img/masai/fleet-showcase.png');
        }
        $coverImage = null;

        if (File::exists($fleetImage)) {
            $destDir = storage_path('app/public/images/cars');
            if (! File::isDirectory($destDir)) {
                File::makeDirectory($destDir, 0755, true);
            }
            $coverImage = 'masai-kia-sorento-fleet.png';
            File::copy($fleetImage, $destDir . '/' . $coverImage);
        }

        $sorentoDescription = '<p>Our signature <strong>Kia Sorento</strong> fleet — four identical premium white SUVs, meticulously maintained for comfort on every road.</p>'
            . '<ul>'
            . '<li><strong>Seats:</strong> Up to 7 passengers with generous legroom</li>'
            . '<li><strong>Comfort:</strong> Automatic transmission, climate control, tinted privacy windows</li>'
            . '<li><strong>Utility:</strong> Roof rails for extra luggage, alloy wheels, chrome accents</li>'
            . '<li><strong>Ideal for:</strong> Families, business groups, airport transfers, and upcountry travel</li>'
            . '</ul>'
            . '<p class="mb-0"><em>Long-term rentals (weekly/monthly) — contact us for a negotiated rate.</em></p>';

        $fleet = [
            [
                'slug' => 'kia-sorento-self-drive',
                'name' => 'Kia Sorento — Self Drive',
                'brand' => 'Kia',
                'model' => 'Sorento',
                'fuel_type' => 'Petrol (fuel not included)',
                'seats' => 7,
                'transmission' => 'Automatic',
                'driver_available' => false,
                'self_drive' => true,
                'price_per_day' => 80000,
                'price_per_week' => 500000,
                'price_per_month' => null,
                'total_units' => 4,
                'description' => $sorentoDescription . $this->pricingBlock([
                    'Daily rate' => '80,000 RWF / day',
                    'Weekly rate' => '500,000 RWF / week',
                    'Monthly' => 'Negotiable — contact us',
                ]),
            ],
            [
                'slug' => 'kia-sorento-with-driver',
                'name' => 'Kia Sorento — With Driver',
                'brand' => 'Kia',
                'model' => 'Sorento',
                'fuel_type' => 'Petrol (fuel included)',
                'seats' => 7,
                'transmission' => 'Automatic',
                'driver_available' => true,
                'self_drive' => false,
                'price_per_day' => 150000,
                'price_per_week' => 900000,
                'price_per_month' => null,
                'total_units' => 4,
                'description' => $sorentoDescription . $this->pricingBlock([
                    'Daily rate (driver + fuel)' => '150,000 RWF / day',
                    'Weekly rate' => '900,000 RWF / week',
                    'Monthly' => 'Negotiable — contact us',
                ]),
            ],
            [
                'slug' => 'kia-sorento-with-driver-no-fuel',
                'name' => 'Kia Sorento — With Driver (No Fuel)',
                'brand' => 'Kia',
                'model' => 'Sorento',
                'fuel_type' => 'Petrol (fuel not included)',
                'seats' => 7,
                'transmission' => 'Automatic',
                'driver_available' => true,
                'self_drive' => false,
                'price_per_day' => 120000,
                'price_per_week' => 700000,
                'price_per_month' => null,
                'total_units' => 4,
                'description' => $sorentoDescription . $this->pricingBlock([
                    'Daily rate (driver, no fuel)' => '120,000 RWF / day',
                    'Weekly rate' => '700,000 RWF / week',
                    'Monthly' => 'Negotiable — contact us',
                ]),
            ],
        ];

        foreach ($fleet as $row) {
            $image = $coverImage;
            Car::updateOrCreate(
                ['slug' => $row['slug']],
                array_merge($row, [
                    'added_by' => $addedBy,
                    'listing_type' => 'rent',
                    'status' => 'available',
                    'image' => $image,
                ])
            );
        }

        $this->command->info('Seeded ' . count($fleet) . ' Masai Business Travels vehicles.');
    }

    /**
     * @param  array<string, string>  $lines
     */
    private function pricingBlock(array $lines): string
    {
        $html = '<div class="mt-3"><strong>Pricing</strong><ul class="mb-0">';
        foreach ($lines as $label => $price) {
            $html .= '<li><strong>' . e($label) . ':</strong> ' . e($price) . '</li>';
        }
        $html .= '</ul></div>';

        return $html;
    }
}
