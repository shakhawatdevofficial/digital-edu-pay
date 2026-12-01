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
        $plans = [
            [
                'name' => 'Basic Plan',
                'setup_charge' => '2,000 BDT',
                'subtitle' => null,
                'is_popular' => false,
                'is_custom' => false,
                'sort_order' => 1,
                'ranges' => [
                    ['label' => '0–300 Students', 'price' => 2000],
                    ['label' => '301–500 Students', 'price' => 3000],
                    ['label' => '501–1000 Students', 'price' => 4500],
                    ['label' => '1001–1500 Students', 'price' => 6000],
                    ['label' => '1501–2000 Students', 'price' => 7000],
                ],
                'features' => [
                    'DigiPay Gateway',
                    'MyBD SMS Integration',
                    'Unique Payment Link',
                    'Notice Board',
                ],
            ],
            [
                'name' => 'Standard Plan',
                'setup_charge' => '3,000 BDT',
                'subtitle' => null,
                'is_popular' => true,
                'is_custom' => false,
                'sort_order' => 2,
                'ranges' => [
                    ['label' => '0–300 Students', 'price' => 2500],
                    ['label' => '301–500 Students', 'price' => 3500],
                    ['label' => '501–1000 Students', 'price' => 5000],
                    ['label' => '1001–1500 Students', 'price' => 6500],
                    ['label' => '1501–2000 Students', 'price' => 8000],
                ],
                'features' => [
                    'Everything in Basic',
                    'Expenditure & Ledger',
                    'Parent & Student Portal',
                    'Email Reminders',
                ],
            ],
            [
                'name' => 'Pro Plan',
                'setup_charge' => '5,000 BDT',
                'subtitle' => null,
                'is_popular' => false,
                'is_custom' => false,
                'sort_order' => 3,
                'ranges' => [
                    ['label' => '0–300 Students', 'price' => 4000],
                    ['label' => '301–500 Students', 'price' => 5000],
                    ['label' => '501–1000 Students', 'price' => 7000],
                    ['label' => '1001–1500 Students', 'price' => 9000],
                    ['label' => '1501–2000 Students', 'price' => 11000],
                ],
                'features' => [
                    'Everything in Standard',
                    'Advanced Analytics',
                    'Custom School Mini-Site',
                    'Priority Support',
                ],
            ],
            [
                'name' => 'Custom Plan',
                'setup_charge' => 'Custom',
                'subtitle' => 'Unlimited Students & Branches',
                'is_popular' => false,
                'is_custom' => true,
                'sort_order' => 4,
                'ranges' => [],
                'features' => [
                    'Everything from Pro Plan',
                    'Multi-Campus Consolidation',
                    'Custom Domain School Portal',
                    'Dedicated Account Manager',
                    '1 Copy White-Label Option',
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
