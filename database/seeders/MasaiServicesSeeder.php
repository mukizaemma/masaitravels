<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasaiServicesSeeder extends Seeder
{
    public function run(): void
    {
        $addedBy = User::query()->orderBy('id')->value('id') ?? 1;

        $items = [
            [
                'title' => 'Self-drive car rental',
                'icon' => 'fa-car-side',
                'excerpt' => 'Take the wheel in a premium SUV — flexible daily, weekly, or monthly hire across Rwanda.',
                'description' => "Browse our Kia Sorento fleet and book online in minutes.\n\n• Clear RWF daily rates\n• Airport or city pickup\n• Well-maintained vehicles\n• Flexible rental periods",
                'sort_order' => 1,
            ],
            [
                'title' => 'Car with professional driver',
                'icon' => 'fa-user-tie',
                'excerpt' => 'Sit back while an experienced chauffeur handles Kigali traffic and upcountry routes.',
                'description' => "Ideal for business travel, events, and visitors who prefer not to drive.\n\n• Professional, discreet drivers\n• City and upcountry trips\n• Hourly, daily, or long-term hire",
                'sort_order' => 2,
            ],
            [
                'title' => 'Airport & city transfers',
                'icon' => 'fa-plane-arrival',
                'excerpt' => 'Meet-and-greet pickups at KGL, hotel transfers, and reliable city-to-city transport.',
                'description' => "Arrive in Rwanda stress-free with a vehicle waiting for you.\n\n• Kigali International Airport (KGL)\n• Hotel and office pickups\n• Flight tracking on request",
                'sort_order' => 3,
            ],
            [
                'title' => 'Corporate & executive travel',
                'icon' => 'fa-briefcase',
                'excerpt' => 'Dedicated vehicles for companies, NGOs, embassies, and delegations.',
                'description' => "Tailored mobility for teams that need consistency and discretion.\n\n• Monthly contracts available\n• Multiple vehicle types\n• Priority support and billing",
                'sort_order' => 4,
            ],
            [
                'title' => 'Long-term fleet hire',
                'icon' => 'fa-calendar-alt',
                'excerpt' => 'Extended rentals with negotiated rates — ideal for projects, relocations, and residencies.',
                'description' => "When you need a vehicle for weeks or months, we build a package that fits.\n\n• Negotiated monthly pricing\n• Dedicated account contact\n• Fleet options for teams",
                'sort_order' => 5,
            ],
            [
                'title' => 'List your car with us',
                'icon' => 'fa-handshake',
                'excerpt' => 'Car owners and drivers — partner with Masai Business Travels and reach premium clients.',
                'description' => "Share your vehicle details and join our partner network.\n\n• Simple online submission\n• Admin review and approval\n• Marketing to our client base",
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['title']);

            Service::updateOrCreate(
                ['slug' => $slug],
                array_merge($item, [
                    'slug' => $slug,
                    'status' => 'Active',
                    'added_by' => $addedBy,
                ])
            );
        }

        Service::query()
            ->where(function ($q) {
                $q->where('slug', 'like', '%car-sale%')
                    ->orWhere('slug', 'like', '%apartment%')
                    ->orWhere('title', 'like', '%apartment%')
                    ->orWhere('title', 'like', '%List your property%');
            })
            ->update(['status' => 'Inactive']);

        $this->command?->info('Seeded ' . count($items) . ' Masai services.');
    }
}
