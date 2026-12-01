<?php

namespace Database\Seeders;

use App\Models\InstitutionType;
use Illuminate\Database\Seeder;

class InstitutionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Schools',
                'description' => 'Class & section-wise monthly tuition, exam fees, and instant parent SMS receipts.',
                'icon' => 'building-2',
                'color' => 'indigo',
                'sort_order' => 1,
            ],
            [
                'title' => 'Colleges',
                'description' => 'Streamlined admission fees, department-wise ledgers, and automated due reminders.',
                'icon' => 'book-open',
                'color' => 'purple',
                'sort_order' => 2,
            ],
            [
                'title' => 'Kindergartens',
                'description' => 'Simple Bangla QR & MFS fee collection for busy parents with zero paperwork.',
                'icon' => 'sparkles',
                'color' => 'blue',
                'sort_order' => 3,
            ],
            [
                'title' => 'Madrasas',
                'description' => 'Transparent income-expense tracking, offline cash entry, and monthly audit reports.',
                'icon' => 'landmark',
                'color' => 'emerald',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            InstitutionType::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
