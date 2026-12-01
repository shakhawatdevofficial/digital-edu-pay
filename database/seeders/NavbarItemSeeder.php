<?php

namespace Database\Seeders;

use App\Models\NavbarItem;
use Illuminate\Database\Seeder;

class NavbarItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['label' => 'Home', 'url' => '#top', 'is_active_pill' => true, 'sort_order' => 1],
            ['label' => 'Features', 'url' => '#features', 'is_active_pill' => false, 'sort_order' => 2],
            ['label' => 'Pricing', 'url' => '#packages', 'is_active_pill' => false, 'sort_order' => 3],
            ['label' => 'FAQ', 'url' => '#faq', 'is_active_pill' => false, 'sort_order' => 4],
            ['label' => 'About', 'url' => '#how-it-works', 'is_active_pill' => false, 'sort_order' => 5],
            ['label' => 'Contact', 'url' => '#contact', 'is_active_pill' => false, 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            NavbarItem::updateOrCreate(
                ['label' => $item['label']],
                $item
            );
        }
    }
}
