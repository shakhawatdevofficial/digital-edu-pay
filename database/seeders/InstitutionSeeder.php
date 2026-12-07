<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\InstitutionCategory;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        $plans = Plan::all();

        $institutes = [
            [
                'name' => 'Viqarunnisa Noon School and College',
                'cat' => 'School',
                'eiin' => '108357',
                'phone' => '01711220001',
                'email' => 'info@vnsc.edu.bd',
                'address' => '1/A New Bailey Road, Dhaka-1000',
                'student_range' => '1001–2000 শিক্ষার্থী',
            ],
            [
                'name' => 'Notre Dame College',
                'cat' => 'College',
                'eiin' => '108274',
                'phone' => '01711220002',
                'email' => 'office@ndc.edu.bd',
                'address' => 'Toyenbee Circular Road, Motijheel, Dhaka-1000',
                'student_range' => '1001–2000 শিক্ষার্থী',
            ],
            [
                'name' => 'Rajuk Uttara Model College',
                'cat' => 'College',
                'eiin' => '108573',
                'phone' => '01711220003',
                'email' => 'admin@rajukcollege.edu.bd',
                'address' => 'Sector-6, Uttara Model Town, Dhaka-1230',
                'student_range' => '1001–2000 শিক্ষার্থী',
            ],
            [
                'name' => 'Holy Cross Girls High School',
                'cat' => 'School',
                'eiin' => '108221',
                'phone' => '01711220004',
                'email' => 'contact@holycrossschool.edu.bd',
                'address' => 'Tejgaon, Dhaka-1215',
                'student_range' => '501–1000 শিক্ষার্থী',
            ],
            [
                'name' => 'Tamirul Millat Kamil Madrasah',
                'cat' => 'Madrasa',
                'eiin' => '108312',
                'phone' => '01711220005',
                'email' => 'info@tamirulmillat.edu.bd',
                'address' => 'Mirhajirbag, Jatrabari, Dhaka-1204',
                'student_range' => '501–1000 শিক্ষার্থী',
            ],
            [
                'name' => 'Chittagong Collegiate School',
                'cat' => 'School',
                'eiin' => '104261',
                'phone' => '01711220006',
                'email' => 'info@ccs.edu.bd',
                'address' => 'Ice Factory Road, Chattogram-4000',
                'student_range' => '501–1000 শিক্ষার্থী',
            ],
            [
                'name' => 'Sylhet Government Pilot High School',
                'cat' => 'School',
                'eiin' => '130446',
                'phone' => '01711220007',
                'email' => 'admin@sgphs.edu.bd',
                'address' => 'Kalighat, Sylhet-3100',
                'student_range' => '301–500 শিক্ষার্থী',
            ],
            [
                'name' => 'Rajshahi Collegiate School',
                'cat' => 'School',
                'eiin' => '126455',
                'phone' => '01711220008',
                'email' => 'contact@rcs.edu.bd',
                'address' => 'Saheb Bazar, Boalia, Rajshahi-6100',
                'student_range' => '301–500 শিক্ষার্থী',
            ],
            [
                'name' => 'Scholastica Kindergarten & Junior School',
                'cat' => 'Kindergarten',
                'eiin' => '108901',
                'phone' => '01711220009',
                'email' => 'admissions@scholastica.edu.bd',
                'address' => 'Road-71, Gulshan-2, Dhaka-1212',
                'student_range' => '0–300 শিক্ষার্থী',
            ],
            [
                'name' => 'Udvash Academic & Admission Care',
                'cat' => 'Coaching Center',
                'eiin' => '108999',
                'phone' => '01711220010',
                'email' => 'support@udvash.com',
                'address' => '78/E Green Road, Farmgate, Dhaka-1215',
                'student_range' => '501–1000 শিক্ষার্থী',
            ],
        ];

        foreach ($institutes as $idx => $item) {
            $category = InstitutionCategory::firstOrCreate(['name' => $item['cat']]);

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

            Institution::updateOrCreate(
                ['email' => $item['email']],
                [
                    'user_id' => $owner->id,
                    'institution_category_id' => $category->id,
                    'plan_id' => $plan?->id,
                    'name' => $item['name'],
                    'slug' => Str::slug($item['name']),
                    'logo' => 'assets/images/institution_logos/' . Str::slug($item['name']) . '.png',
                    'eiin' => $item['eiin'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                    'student_range' => $item['student_range'],
                    'monthly_price' => $monthlyFee,
                    'setup_charge' => 2000,
                    'payment_status' => 'paid',
                    'status' => true,
                ]
            );

            if ($plan) {
                $subscription = Subscription::updateOrCreate(
                    ['user_id' => $owner->id, 'plan_id' => $plan->id],
                    [
                        'student_range' => $item['student_range'],
                        'billing_cycle' => 'monthly',
                        'monthly_fee' => $monthlyFee,
                        'setup_charge' => 2000,
                        'status' => 'active',
                        'starts_at' => now()->subDays(15),
                        'ends_at' => now()->addDays(15),
                    ]
                );

                Payment::updateOrCreate(
                    ['invoice_number' => 'INV-INST-' . (1001 + $idx)],
                    [
                        'user_id' => $owner->id,
                        'plan_id' => $plan->id,
                        'subscription_id' => $subscription->id,
                        'transaction_id' => 'TXN-INST-' . Str::upper(Str::random(8)),
                        'student_range' => $item['student_range'],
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
        }
    }
}
