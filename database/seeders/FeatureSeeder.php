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
        Feature::query()->delete();

        $features = [
            [
                'title' => 'অনলাইন ফি কালেকশন (DGePay)',
                'description' => 'প্রতিষ্ঠানভিত্তিক DGePay দিয়ে নিরাপদ ও নির্ভরযোগ্য অনলাইন পেমেন্ট।',
                'icon' => 'credit-card',
                'color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'title' => 'ক্যাশ কালেকশন ও QR রিসিট',
                'description' => 'ম্যানুয়াল ক্যাশ কালেকশন এবং QR কোডসহ ডিজিটাল রিসিট প্রিন্ট।',
                'icon' => 'qr-code',
                'color' => 'emerald',
                'sort_order' => 2,
            ],
            [
                'title' => 'শিক্ষার্থী ও অভিভাবক ব্যবস্থাপনা',
                'description' => 'একজন শিক্ষার্থীর একাধিক অভিভাবক এবং এক অভিভাবকের একাধিক শিক্ষার্থী।',
                'icon' => 'users',
                'color' => 'emerald',
                'sort_order' => 3,
            ],
            [
                'title' => 'মাসিক ফি ও বকেয়া জেনারেশন',
                'description' => 'ক্লাস ফি, গ্রুপ ডিসকাউন্টসহ স্বয়ংক্রিয় মাসিক ফি তৈরি ও বকেয়া ট্র্যাকিং।',
                'icon' => 'calendar-days',
                'color' => 'emerald',
                'sort_order' => 4,
            ],
            [
                'title' => 'Bulk SMS নোটিফিকেশন',
                'description' => 'ফি জেনারেশন, পেমেন্ট বা জরুরি বার্তা একসাথে পাঠান।',
                'icon' => 'mail',
                'color' => 'emerald',
                'sort_order' => 5,
            ],
            [
                'title' => 'Parent Portal ও Payment History',
                'description' => 'অভিভাবকরা তাদের সন্তানদের ফি, বকেয়া ও পেমেন্ট ইতিহাস দেখতে পারবেন।',
                'icon' => 'user-check',
                'color' => 'emerald',
                'sort_order' => 6,
            ],
            [
                'title' => 'রিপোর্ট ও অ্যানালিটিক্স',
                'description' => 'আদায়, বকেয়া, ক্লাসভিত্তিক ও মাসভিত্তিক বিস্তারিত রিপোর্ট।',
                'icon' => 'bar-chart-3',
                'color' => 'emerald',
                'sort_order' => 7,
            ],
            [
                'title' => 'সাবস্ক্রিপশন ও বিলিং',
                'description' => 'মাসিক/বার্ষিক প্ল্যান, কূপন, VAT এবং পেমেন্ট হিস্ট্রি সহ সম্পূর্ণ বিলিং ব্যবস্থাপনা।',
                'icon' => 'receipt',
                'color' => 'emerald',
                'sort_order' => 8,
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
