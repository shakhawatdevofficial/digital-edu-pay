<?php

namespace Database\Seeders;

use App\Models\HowItWork;
use Illuminate\Database\Seeder;

class HowItWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HowItWork::query()->delete();

        $steps = [
            [
                'step_number' => 1,
                'title' => 'প্রতিষ্ঠান রেজিস্ট্রেশন',
                'description' => 'আপনার শিক্ষা প্রতিষ্ঠান রেজিস্ট্রেশন করুন ও অ্যাক্টিভ করুন',
                'sort_order' => 1,
            ],
            [
                'step_number' => 2,
                'title' => 'ক্লাস ও শিক্ষার্থী সেটআপ',
                'description' => 'ক্লাস, সেকশন ও শিক্ষার্থীদের তথ্য যোগ করুন',
                'sort_order' => 2,
            ],
            [
                'step_number' => 3,
                'title' => 'মাসিক ফি জেনারেট',
                'description' => 'ক্লাসের ফি ও গ্রুপ ডিসকাউন্ট অনুযায়ী মাসিক ফি তৈরি করুন',
                'sort_order' => 3,
            ],
            [
                'step_number' => 4,
                'title' => 'অনলাইন/ক্যাশ পেমেন্ট গ্রহণ',
                'description' => 'DGePay (bKash/Nagad/কার্ড) বা ক্যাশে ফি গ্রহণ করুন',
                'sort_order' => 4,
            ],
            [
                'step_number' => 5,
                'title' => 'রিপোর্ট ও রিসিট দেখুন',
                'description' => 'আদায়, বকেয়া ও অন্যান্য রিপোর্ট দেখুন এবং QR রিসিট প্রিন্ট করুন',
                'sort_order' => 5,
            ],
        ];

        foreach ($steps as $step) {
            HowItWork::updateOrCreate(
                ['title' => $step['title']],
                $step
            );
        }
    }
}
