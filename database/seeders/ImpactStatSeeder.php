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
        ImpactStat::query()->delete();

        $stats = [
            [
                'value' => '১০০+',
                'label' => 'সন্তুষ্ট প্রতিষ্ঠান',
                'icon' => 'school',
                'color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'value' => '৫০,০০০+',
                'label' => 'শিক্ষার্থী ও অভিভাবক',
                'icon' => 'users',
                'color' => 'emerald',
                'sort_order' => 2,
            ],
            [
                'value' => '৯৯.৯%',
                'label' => 'নিরাপদ ও নির্ভরযোগ্য',
                'icon' => 'shield-check',
                'color' => 'purple',
                'sort_order' => 3,
            ],
            [
                'value' => '১০ লক্ষ+',
                'label' => 'সফল লেনদেন',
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
