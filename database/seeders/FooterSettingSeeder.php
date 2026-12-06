<?php

namespace Database\Seeders;

use App\Models\FooterSetting;
use Illuminate\Database\Seeder;

class FooterSettingSeeder extends Seeder
{
    public function run(): void
    {
        FooterSetting::updateOrCreate(
            ['id' => 1],
            [
                'description' => 'স্কুল, কলেজ, মাদ্রাসা ও কোচিং সেন্টারের জন্য সমন্বিত ফি কালেকশন ও বিলিং ম্যানেজমেন্ট প্ল্যাটফর্ম।',
                'quick_links' => [
                    ['label' => 'হোম', 'url' => '#top'],
                    ['label' => 'ফিচারসমূহ', 'url' => '#features'],
                    ['label' => 'যেভাবে কাজ করে', 'url' => '#how-it-works'],
                    ['label' => 'প্যাকেজ ও মূল্য', 'url' => '#packages'],
                ],
                'platform_links' => [
                    ['label' => 'স্কুল রেজিস্ট্রেশন', 'url' => '/register'],
                    ['label' => 'লগইন', 'url' => '/login'],
                    ['label' => 'FAQ', 'url' => '#faq'],
                    ['label' => 'যোগাযোগ', 'url' => '#contact-us'],
                ],
                'phone' => '+880 1700 123456',
                'email' => 'support@digitaledupay.com',
                'address' => 'ঢাকা, বাংলাদেশ',
                'social_links' => [
                    ['icon' => 'facebook', 'url' => '#', 'status' => true],
                    ['icon' => 'youtube', 'url' => '#', 'status' => true],
                    ['icon' => 'linkedin', 'url' => '#', 'status' => true],
                ],
                'facebook_url' => '#',
                'youtube_url' => '#',
                'linkedin_url' => '#',
                'copyright_text' => '© 2026 Digital Edu Pay. সর্বস্বত্ব সংরক্ষিত।',
            ]
        );
    }
}
