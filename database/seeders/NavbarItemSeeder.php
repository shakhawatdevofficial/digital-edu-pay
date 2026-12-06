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
        NavbarItem::query()->delete();

        $items = [
            ['label' => 'হোম', 'url' => '#top', 'is_active_pill' => true, 'sort_order' => 1],
            ['label' => 'ফিচারসমূহ', 'url' => '#features', 'is_active_pill' => false, 'sort_order' => 2],
            ['label' => 'যেভাবে কাজ করে', 'url' => '#how-it-works', 'is_active_pill' => false, 'sort_order' => 3],
            ['label' => 'প্যাকেজ ও মূল্য', 'url' => '#packages', 'is_active_pill' => false, 'sort_order' => 4],
            ['label' => 'FAQ', 'url' => '#faq', 'is_active_pill' => false, 'sort_order' => 5],
            ['label' => 'যোগাযোগ', 'url' => '#contact-us', 'is_active_pill' => false, 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            NavbarItem::updateOrCreate(
                ['label' => $item['label']],
                $item
            );
        }
    }
}
