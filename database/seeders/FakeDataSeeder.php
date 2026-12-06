<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Coupon;
use App\Models\DgePaySetting;
use App\Models\Institution;
use App\Models\InstitutionCategory;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\SchoolClass;
use App\Models\SmsSetting;
use App\Models\Student;
use App\Models\StudentGroup;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FakeDataSeeder extends Seeder
{
    public function run(): void
    {
        $plans = Plan::all();
        $defaultPlan = $plans->first();

        // 1. Coupons
        $coupons = [
            ['code' => 'EDU10', 'discount_type' => 'percentage', 'discount_value' => 10, 'max_uses' => 100, 'per_user_limit' => 1, 'status' => true],
            ['code' => 'SCHOOL500', 'discount_type' => 'flat', 'discount_value' => 500, 'max_uses' => 50, 'per_user_limit' => 1, 'status' => true],
            ['code' => 'WELCOME20', 'discount_type' => 'percentage', 'discount_value' => 20, 'max_uses' => 30, 'per_user_limit' => 1, 'status' => true],
            ['code' => 'FLAT1000', 'discount_type' => 'flat', 'discount_value' => 1000, 'max_uses' => 25, 'per_user_limit' => 1, 'status' => true],
            ['code' => 'SPECIAL15', 'discount_type' => 'percentage', 'discount_value' => 15, 'max_uses' => 40, 'per_user_limit' => 2, 'status' => true],
        ];
        foreach ($coupons as $c) {
            Coupon::updateOrCreate(
                ['code' => $c['code']],
                array_merge($c, [
                    'plan_id' => $defaultPlan?->id,
                    'used_count' => rand(0, 5),
                    'start_date' => now()->subDays(10),
                    'end_date' => now()->addMonths(6),
                ])
            );
        }

        // 2. Institution Categories
        $categoryNames = ['School', 'College', 'Madrasa', 'University', 'Coaching Center', 'Kindergarten'];
        $categories = [];
        foreach ($categoryNames as $catName) {
            $categories[$catName] = InstitutionCategory::firstOrCreate(['name' => $catName]);
        }

        // 3. Institutions & Owners + Subscriptions + Payments + SMS & DGePay Settings
        $instData = [
            ['name' => 'Ideal School & College', 'cat' => 'School', 'eiin' => '108234', 'phone' => '01711000001', 'email' => 'school1@digitaledupay.com', 'address' => 'Motijheel, Dhaka-1000'],
            ['name' => 'Dhaka Model College', 'cat' => 'College', 'eiin' => '108235', 'phone' => '01711000002', 'email' => 'school2@digitaledupay.com', 'address' => 'Mirpur-10, Dhaka-1216'],
            ['name' => 'Darul Ulum Madrasa', 'cat' => 'Madrasa', 'eiin' => '108236', 'phone' => '01711000003', 'email' => 'school3@digitaledupay.com', 'address' => 'Uttara, Dhaka-1230'],
            ['name' => 'Sunrise Kindergarten', 'cat' => 'Kindergarten', 'eiin' => '108237', 'phone' => '01711000004', 'email' => 'school4@digitaledupay.com', 'address' => 'Dhanmondi, Dhaka-1209'],
            ['name' => 'Progoty Coaching Center', 'cat' => 'Coaching Center', 'eiin' => '108238', 'phone' => '01711000005', 'email' => 'school5@digitaledupay.com', 'address' => 'Farmgate, Dhaka-1215'],
        ];

        $institutions = [];
        foreach ($instData as $idx => $item) {
            $owner = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'] . ' Admin',
                    'phone' => $item['phone'],
                    'password' => Hash::make('password'),
                    'role' => 'school',
                    'is_active' => true,
                ]
            );

            $plan = $plans->count() > 0 ? $plans[$idx % $plans->count()] : null;
            $monthlyFee = $plan && !empty($plan->ranges) ? ($plan->ranges[0]['price'] ?? 2000) : 2000;

            $institution = Institution::updateOrCreate(
                ['email' => $item['email']],
                [
                    'user_id' => $owner->id,
                    'institution_category_id' => $categories[$item['cat']]->id,
                    'plan_id' => $plan?->id,
                    'name' => $item['name'],
                    'slug' => Str::slug($item['name']) . '-' . ($idx + 1),
                    'eiin' => $item['eiin'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                    'student_range' => '0–300 শিক্ষার্থী',
                    'monthly_price' => $monthlyFee,
                    'setup_charge' => 2000,
                    'payment_status' => 'paid',
                    'status' => true,
                ]
            );
            $institutions[] = $institution;

            if ($plan) {
                $sub = Subscription::updateOrCreate(
                    ['user_id' => $owner->id, 'plan_id' => $plan->id],
                    [
                        'student_range' => '0–300 শিক্ষার্থী',
                        'billing_cycle' => 'monthly',
                        'monthly_fee' => $monthlyFee,
                        'setup_charge' => 2000,
                        'status' => 'active',
                        'starts_at' => now()->subDays(15),
                        'ends_at' => now()->addDays(15),
                    ]
                );

                Payment::updateOrCreate(
                    ['invoice_number' => 'INV-FAKE-' . (1001 + $idx)],
                    [
                        'user_id' => $owner->id,
                        'plan_id' => $plan->id,
                        'subscription_id' => $sub->id,
                        'transaction_id' => 'TXN-FAKE-' . Str::upper(Str::random(8)),
                        'student_range' => '0–300 শিক্ষার্থী',
                        'billing_cycle' => 'monthly',
                        'subtotal' => $monthlyFee,
                        'vat_amount' => round($monthlyFee * 0.05, 2),
                        'discount_amount' => 0,
                        'total_amount' => round($monthlyFee * 1.05, 2),
                        'payment_method' => 'bkash',
                        'status' => 'paid',
                        'paid_at' => now()->subDays(15),
                    ]
                );
            }

            SmsSetting::updateOrCreate(
                ['user_id' => $owner->id],
                [
                    'base_url' => 'https://smsplus.sslwireless.com/api/v3/send-sms',
                    'api_token' => 'demo-sms-token-' . ($idx + 1) . '-' . Str::random(10),
                    'sid' => 'DIGITALEDU',
                    'is_active' => true,
                ]
            );

            DgePaySetting::updateOrCreate(
                ['user_id' => $owner->id],
                [
                    'base_url' => 'https://sandbox.dgepay.com/api',
                    'client_id' => 'demo_client_id_' . ($idx + 1),
                    'client_secret_key' => 'demo_secret_' . Str::random(16),
                    'client_api_key' => 'demo_api_key_' . Str::random(16),
                ]
            );
        }

        // 4. Contacts
        $contacts = [
            ['name' => 'মোঃ রফিকুল ইসলাম', 'email' => 'rafiq@example.com', 'phone' => '01712345601', 'subject' => 'প্যাকেজ সম্পর্কে জানতে চাই', 'message' => 'আমাদের স্কুলে ৮০০ শিক্ষার্থী আছে। কোন প্যাকেজটি ভালো হবে?'],
            ['name' => 'তানজিলা আক্তার', 'email' => 'tanzila@example.com', 'phone' => '01812345602', 'subject' => 'ডেমো দেখতে চাই', 'message' => 'দয়া করে আমাদের মাদ্রাসার জন্য একটি লাইভ ডেমো দেখাবেন কি?'],
            ['name' => 'কামরুল হাসান', 'email' => 'kamrul@example.com', 'phone' => '01912345603', 'subject' => 'SMS গেটওয়ে সেটআপ', 'message' => 'বিকাশ ও নগদ পেমেন্টের সাথে কি অটো SMS যাবে?'],
            ['name' => 'সাবিনা ইয়াসমিন', 'email' => 'sabina@example.com', 'phone' => '01612345604', 'subject' => 'কাস্টম প্রাইসিং', 'message' => 'আমাদের ৩টি শাখা আছে, এন্টারপ্রাইজ প্যাকেজের মূল্য জানতে চাই।'],
        ];
        foreach ($contacts as $c) {
            Contact::firstOrCreate(['email' => $c['email'], 'subject' => $c['subject']], $c);
        }

        // 5. Parents (25 Parents)
        $parents = [];
        for ($p = 1; $p <= 25; $p++) {
            $parents[] = User::updateOrCreate(
                ['email' => "parent{$p}@digitaledupay.com"],
                [
                    'name' => "অভিভাবক {$p}",
                    'phone' => '01800000' . str_pad((string) $p, 3, '0', STR_PAD_LEFT),
                    'password' => Hash::make('password'),
                    'role' => 'parent',
                    'is_active' => true,
                ]
            );
        }

        // 6. Classes, Student Groups & 120+ Students for the first 2 Institutions
        $sections = ['A', 'B', 'C', 'D'];
        $groupDefs = [
            ['name' => 'Poor', 'discount_type' => 'percentage', 'discount_amount' => 50],
            ['name' => 'Scholarship', 'discount_type' => 'percentage', 'discount_amount' => 100],
            ['name' => 'Merit', 'discount_type' => 'percentage', 'discount_amount' => 25],
            ['name' => 'Sibling', 'discount_type' => 'flat', 'discount_amount' => 200],
        ];

        foreach (array_slice($institutions, 0, 2) as $instIdx => $inst) {
            $groups = [];
            foreach ($groupDefs as $gd) {
                $groups[] = StudentGroup::firstOrCreate(
                    ['user_id' => $inst->user_id, 'institution_id' => $inst->id, 'name' => $gd['name']],
                    ['discount_type' => $gd['discount_type'], 'discount_amount' => $gd['discount_amount']]
                );
            }

            $parentIdx = 0;
            for ($cls = 1; $cls <= 10; $cls++) {
                $section = $sections[($cls - 1) % count($sections)];
                $schoolClass = SchoolClass::firstOrCreate(
                    ['user_id' => $inst->user_id, 'institution_id' => $inst->id, 'name' => "Class {$cls}", 'section' => $section],
                    ['monthly_fee' => 800 + ($cls * 150), 'status' => true]
                );

                // 12 students in most classes, 20 in Class 1 & Class 5 for the first school (120+ total)
                $studentCount = ($instIdx === 0 && in_array($cls, [1, 5])) ? 20 : 12;
                if ($instIdx === 1) {
                    $studentCount = 6; // 60 students in 2nd school, 136 in 1st school => 196 total!
                }

                for ($s = 1; $s <= $studentCount; $s++) {
                    $roll = str_pad((string) $s, 2, '0', STR_PAD_LEFT);
                    $groupId = ($s % 4 === 0) ? $groups[$s % count($groups)]->id : null;

                    $student = Student::firstOrCreate(
                        [
                            'user_id' => $inst->user_id,
                            'institution_id' => $inst->id,
                            'school_class_id' => $schoolClass->id,
                            'roll_number' => $s,
                        ],
                        [
                            'student_group_id' => $groupId,
                            'name' => "শিক্ষার্থী {$cls}{$section}-{$roll}",
                        ]
                    );

                    $parent = $parents[$parentIdx % count($parents)];
                    $student->parents()->syncWithoutDetaching([$parent->id]);
                    $parentIdx++;
                }
            }
        }
    }
}
