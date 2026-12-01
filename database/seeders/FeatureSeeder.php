<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'title' => 'Online Fee Collection',
                'description' => 'Accept payments via multiple methods',
                'icon' => 'zap',
                'color' => 'blue',
                'sort_order' => 1,
            ],
            [
                'title' => 'Secure & Reliable',
                'description' => 'Bank-grade security & data protection',
                'icon' => 'shield-check',
                'color' => 'emerald',
                'sort_order' => 2,
            ],
            [
                'title' => 'Instant SMS Notification',
                'description' => 'Auto confirm & remind parents',
                'icon' => 'bell',
                'color' => 'orange',
                'sort_order' => 3,
            ],
            [
                'title' => 'Detailed Reports',
                'description' => 'Income, expense & payment reports',
                'icon' => 'bar-chart-3',
                'color' => 'indigo',
                'sort_order' => 4,
            ],
            [
                'title' => 'Unique Payment Link',
                'description' => 'Share link for direct fee payment',
                'icon' => 'link-2',
                'color' => 'purple',
                'sort_order' => 5,
            ],
            [
                'title' => 'Expense Management',
                'description' => 'Track all school expenses',
                'icon' => 'wallet',
                'color' => 'emerald',
                'sort_order' => 6,
            ],
        ];

        foreach ($features as $feature) {
            Feature::updateOrCreate(
                ['title' => $feature['title']],
                $feature
            );
        }
    }
}
