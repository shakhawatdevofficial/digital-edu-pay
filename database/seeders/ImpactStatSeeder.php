<?php

namespace Database\Seeders;

use App\Models\ImpactStat;
use Illuminate\Database\Seeder;

class ImpactStatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stats = [
            [
                'value' => '100+',
                'label' => 'Happy Schools',
                'icon' => 'school',
                'color' => 'indigo',
                'sort_order' => 1,
            ],
            [
                'value' => '50,000+',
                'label' => 'Students & Parents',
                'icon' => 'users',
                'color' => 'blue',
                'sort_order' => 2,
            ],
            [
                'value' => '99.9%',
                'label' => 'Secure & Reliable',
                'icon' => 'shield-check',
                'color' => 'purple',
                'sort_order' => 3,
            ],
            [
                'value' => '1M+',
                'label' => 'Transactions Processed',
                'icon' => 'badge-check',
                'color' => 'emerald',
                'sort_order' => 4,
            ],
        ];

        foreach ($stats as $stat) {
            ImpactStat::updateOrCreate(
                ['label' => $stat['label']],
                $stat
            );
        }
    }
}
