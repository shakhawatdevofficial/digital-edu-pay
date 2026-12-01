<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Fatima Begum',
                'designation' => 'School Admin, Dhaka',
                'message' => 'Digital Edu Pay streamlined our entire fee collection. Recording offline cash alongside bKash payments saves hours every week.',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=47',
            ],
            [
                'name' => 'Rahim Uddin',
                'designation' => 'Parent, Chattogram',
                'message' => "Paying my child's tuition from home takes less than a minute, and I immediately receive an SMS confirmation receipt.",
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=12',
            ],
            [
                'name' => 'Karim Ahmed',
                'designation' => 'Principal, Rajshahi',
                'message' => 'Having both income reports and expenditure categories in one place keeps our monthly accounts crystal clear.',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=33',
            ],
            [
                'name' => 'Nusrat Sultana',
                'designation' => 'Accountant, Sylhet',
                'message' => 'The unique payment link makes it effortless for parents to pay fees via Bangla QR or Nagad without any login hassle.',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=25',
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
