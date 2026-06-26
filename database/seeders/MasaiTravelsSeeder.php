<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\HomeHireIntro;
use App\Models\HomeHireScenario;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MasaiTravelsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedAbout();
        $this->seedHomeHire();
        $this->call(MasaiServicesSeeder::class);
    }

    protected function seedSettings(): void
    {
        $logoSource = base_path('assets/Masai_Travels-f44c36ae-ec7f-4bed-a4c4-1e302aa0b7ab.png');
        if (! File::exists($logoSource)) {
            $logoSource = public_path('assets/img/masai/logo.png');
        }
        if (! File::exists($logoSource)) {
            $logoSource = base_path('assets/Masai_Business_Travels-b2be34d2-799b-4a2f-b29e-4720737f460e.png');
        }
        $logoName = null;

        if (File::exists($logoSource)) {
            $destDir = storage_path('app/public/images');
            if (! File::isDirectory($destDir)) {
                File::makeDirectory($destDir, 0755, true);
            }
            $logoName = 'masai-travels-logo.png';
            File::copy($logoSource, $destDir . '/' . $logoName);
        }

        $userId = \App\Models\User::query()->orderBy('id')->value('id') ?? 1;

        $payload = [
            'company' => 'Masai Business Travels',
            'tagline' => 'Premium Cars. Black-Tie Service. Drive Your Way.',
            'address' => 'Kigali, Rwanda',
            'business_hours' => 'Open Daily — 24/7 bookings via WhatsApp',
            'whatsapp_enabled' => true,
            'booking_email_enabled' => true,
            'site_theme' => 'dark',
            'user_id' => $userId,
        ];

        if ($logoName) {
            $payload['logo'] = $logoName;
        }

        $setting = Setting::first();
        if ($setting) {
            $setting->update($payload);
        } else {
            Setting::create($payload);
        }
    }

    protected function seedAbout(): void
    {
        $about = About::first();
        $data = [
            'title' => 'Welcome to Masai Business Travels',
            'subTitle' => 'Luxury car hire with or without driver',
            'welcomeMessage' => '<p>Masai Business Travels delivers premium vehicles for business travellers, families, and visitors who expect comfort, reliability, and style.</p><p>Our fleet of well-maintained SUVs and sedans is ready for city drives, airport transfers, and longer journeys across Rwanda.</p>',
            'mission' => 'To provide immaculate vehicles and effortless booking — with transparent pricing and personal service.',
            'vision' => 'To be Rwanda\'s most trusted premium car rental partner.',
            'WhyChooseUs' => 'Premium fleet|With or without driver|Clear daily rates|Long-term deals on request|WhatsApp booking|Maintained vehicles|Airport pickup|Partner network',
            'core_values' => 'Excellence|Integrity|Comfort|Discretion|Reliability',
            'team' => 'A dedicated team ready to match you with the right vehicle for every occasion.',
            'background' => 'Masai Business Travels was built for clients who appreciate quality cars and a seamless rental experience.',
        ];

        if ($about) {
            $about->update($data);
        } else {
            About::create($data + ['user_id' => 1]);
        }
    }

    protected function seedHomeHire(): void
    {
        HomeHireIntro::query()->updateOrCreate(
            ['id' => 1],
            [
                'eyebrow' => 'Masai Business Travels',
                'headline' => 'Arrive in style. Leave the rest to us.',
                'hook' => 'Premium Kia Sorento SUVs and executive vehicles — self-drive or with a professional driver.',
                'hook_highlight' => 'Masai Business Travels',
                'section_eyebrow' => 'Why Masai',
                'section_title' => 'Black-label comfort for every journey',
                'section_lead' => 'Clear daily rates on the website. Long-term hire? We negotiate a fair deal.',
                'cta_primary_label' => 'Browse our fleet',
                'cta_primary_url' => '/cars',
                'cta_secondary_label' => 'List your car with us',
                'cta_secondary_url' => '/list-your-car',
                'show_on_hero' => true,
                'is_active' => true,
            ]
        );

        HomeHireScenario::query()->delete();

        $items = [
            ['icon' => 'fa-gem', 'title' => 'Premium fleet', 'description' => 'Spacious Kia Sorento SUVs — clean, comfortable, and road-ready', 'sort_order' => 1],
            ['icon' => 'fa-user-tie', 'title' => 'Driver or self-drive', 'description' => 'Professional chauffeur or take the wheel yourself', 'sort_order' => 2],
            ['icon' => 'fa-tag', 'title' => 'Clear pricing', 'description' => 'Daily rates published upfront — negotiate for long-term hire', 'sort_order' => 3],
            ['icon' => 'fa-whatsapp', 'title' => 'Instant WhatsApp booking', 'description' => 'Pick your dates, send via WhatsApp — we confirm fast', 'sort_order' => 4],
            ['icon' => 'fa-plane-arrival', 'title' => 'Airport transfers', 'description' => 'Meet-and-greet pickups at KGL and city locations', 'sort_order' => 5],
            ['icon' => 'fa-handshake', 'title' => 'Partner with us', 'description' => 'Car owners and drivers — share your vehicle details with our team', 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            HomeHireScenario::create($item + ['is_active' => true]);
        }
    }
}
