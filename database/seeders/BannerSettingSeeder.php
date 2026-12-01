<?php

namespace Database\Seeders;

use App\Models\BannerSetting;
use Illuminate\Database\Seeder;

class BannerSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BannerSetting::updateOrCreate(
            ['id' => 1],
            [
                'badge_text' => "Bangladesh's Trusted School Payment Solution",
                'title_prefix' => 'Digital Edu',
                'title_highlight' => 'Pay',
                'subtitle' => 'Simplify School Fee Collection & Accounts Management',
                'description' => 'A modern Laravel-based Multi-Tenant SaaS platform for schools, colleges and educational institutions in Bangladesh.',
                'highlights' => [
                    'Online Fee Payment',
                    'Payment Gateway Integration',
                    'Income-Expense Management',
                    'Instant SMS Notification',
                ],
                'primary_btn_text' => 'Get Started Free',
                'primary_btn_url' => '#packages',
                'secondary_btn_text' => 'Watch Demo',
                'secondary_btn_url' => '#how-it-works',
                'banner_image' => 'assets/images/banner.png',
            ]
        );
    }
}
