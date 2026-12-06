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
                'badge_text' => 'বাংলাদেশের শিক্ষা প্রতিষ্ঠানের জন্য সমন্বিত ফি ম্যানেজমেন্ট প্ল্যাটফর্ম',
                'title_prefix' => 'শিক্ষা প্রতিষ্ঠানের ফি কালেকশন',
                'title_highlight' => 'এখন আরও সহজ, দ্রুত ও ডিজিটাল',
                'subtitle' => null,
                'description' => 'Digital Edu Pay একটি আধুনিক ও নিরাপদ SaaS প্ল্যাটফর্ম, যা দিয়ে স্কুল, কলেজ, মাদ্রাসা ও কোচিং সেন্টার সহজেই মাসিক টিউশন ফি জেনারেট, অনলাইন ও ক্যাশ পেমেন্ট গ্রহণ, অভিভাবক পোর্টাল এবং Bulk SMS নোটিফিকেশন পরিচালনা করতে পারে—এক প্ল্যাটফর্মেই।',
                'highlights' => [
                    'অনলাইন ফি পেমেন্ট',
                    'অভিভাবক পোর্টাল',
                    'Bulk SMS নোটিফিকেশন',
                    'QR রিসিট ও ইনভয়েস',
                ],
                'primary_btn_text' => 'এখনই প্রতিষ্ঠান যুক্ত করুন',
                'primary_btn_url' => '#packages',
                'secondary_btn_text' => 'ডেমো দেখুন',
                'secondary_btn_url' => '#how-it-works',
                'banner_image' => 'assets/images/banner.png',
            ]
        );
    }
}
