<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Do we need our own payment gateway or SMS API?',
                'answer' => 'No. Once your school registers, our Super Admin team configures dedicated DigiPay Live API credentials and MyBD SMS gateway access directly for your school panel.',
                'sort_order' => 1,
            ],
            [
                'question' => 'What if a parent pays in cash at the school office?',
                'answer' => 'Your School Admin can mark any student\'s fee as "Paid (Offline)" from the dashboard so your monthly collection reports and Paid/Unpaid lists stay 100% accurate.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Can students pay without logging into a dashboard?',
                'answer' => 'Yes. Each school receives a unique payment link that can be shared via SMS. Students or parents simply select Class, Section, Month, and Student ID to complete payment.',
                'sort_order' => 3,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
