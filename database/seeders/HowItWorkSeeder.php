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
        $steps = [
            [
                'step_number' => 1,
                'title' => 'Pick Your Package',
                'description' => 'Select a monthly plan based on your student count. Pay securely via DigiPay.',
                'sort_order' => 1,
            ],
            [
                'step_number' => 2,
                'title' => 'API & Fee Setup',
                'description' => 'Your dedicated DigiPay & MyBD SMS APIs are linked. Configure classes, sections, and monthly fees.',
                'sort_order' => 2,
            ],
            [
                'step_number' => 3,
                'title' => 'Share Payment Link',
                'description' => 'Share your school\'s unique payment link or invite parents to register on the Parent Portal.',
                'sort_order' => 3,
            ],
            [
                'step_number' => 4,
                'title' => 'Collect & Track',
                'description' => 'Track Paid/Unpaid status, record offline cash, manage expenses, and export monthly reports.',
                'sort_order' => 4,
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
