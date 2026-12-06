<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::query()->delete();

        $plans = [
            [
                'name' => 'Starter',
                'setup_charge' => '২,০০০ টাকা',
                'subtitle' => null,
                'is_popular' => false,
                'is_custom' => false,
                'sort_order' => 1,
                'ranges' => [
                    ['label' => '০–৩০০ শিক্ষার্থী', 'price' => 1000],
                    ['label' => '৩০১–৫০০ শিক্ষার্থী', 'price' => 1500],
                    ['label' => '৫০১–১০০০ শিক্ষার্থী', 'price' => 2000],
                ],
                'features' => [
                    'সর্বোচ্চ ৩০০ শিক্ষার্থী',
                    'ফি জেনারেশন ও কালেকশন',
                    'অনলাইন ও ক্যাশ পেমেন্ট',
                    'বেসিক রিপোর্ট',
                ],
            ],
            [
                'name' => 'Standard',
                'setup_charge' => '৩,০০০ টাকা',
                'subtitle' => null,
                'is_popular' => false,
                'is_custom' => false,
                'sort_order' => 2,
                'ranges' => [
                    ['label' => '০–১,০০০ শিক্ষার্থী', 'price' => 2000],
                    ['label' => '১,০০১–১,৫০০ শিক্ষার্থী', 'price' => 2800],
                ],
                'features' => [
                    'সর্বোচ্চ ১,০০০ শিক্ষার্থী',
                    'স্টার্টারের সব সুবিধা',
                    'Bulk SMS (সীমিত)',
                    'অভিভাবক পোর্টাল',
                ],
            ],
            [
                'name' => 'Premium',
                'setup_charge' => '৫,০০০ টাকা',
                'subtitle' => null,
                'is_popular' => true,
                'is_custom' => false,
                'sort_order' => 3,
                'ranges' => [
                    ['label' => '০–৩,০০০ শিক্ষার্থী', 'price' => 3500],
                    ['label' => '৩,০০১–৫,০০০ শিক্ষার্থী', 'price' => 4500],
                ],
                'features' => [
                    'সর্বোচ্চ ৩,০০০ শিক্ষার্থী',
                    'স্ট্যান্ডার্ডের সব সুবিধা',
                    'Bulk SMS (বেশি)',
                    'উন্নত রিপোর্ট ও অ্যানালিটিক্স',
                    'প্রায়োরিটি সাপোর্ট',
                ],
            ],
            [
                'name' => 'Enterprise (কাস্টম)',
                'setup_charge' => 'কাস্টম',
                'subtitle' => 'কাস্টম মূল্য',
                'is_popular' => false,
                'is_custom' => true,
                'sort_order' => 4,
                'ranges' => [],
                'features' => [
                    '৩,০০০+ শিক্ষার্থী',
                    'কাস্টম ফিচার ও ইন্টিগ্রেশন',
                    'উন্নত সহায়তা (Dedicated)',
                    'আপনার প্রয়োজন অনুযায়ী সমাধান',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['name' => $plan['name']],
                $plan
            );
        }
    }
}
