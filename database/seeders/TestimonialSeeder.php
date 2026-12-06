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
        Testimonial::query()->delete();

        $items = [
            [
                'name' => 'মোঃ আব্দুল করিম',
                'designation' => 'প্রধান শিক্ষক, শান্তিবাগ উচ্চ বিদ্যালয়',
                'message' => 'Digital Edu Pay ব্যবহার করে আমাদের ফি কালেকশন ও হিসাব অনেক সহজ হয়েছে। অভিভাবকেরাও খুব সন্তুষ্ট।',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=33',
            ],
            [
                'name' => 'নাসিমা সুলতানা',
                'designation' => 'অধ্যক্ষ, মডেল কলেজ, ঢাকা',
                'message' => 'অনলাইন ও ক্যাশ—দুভাবেই ফি সংগ্রহ, SMS নোটিফিকেশন ও রিপোর্ট—সবকিছু একই জায়গায় পাচ্ছি। খুবই উপকারী।',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=47',
            ],
            [
                'name' => 'রাশেদুল ইসলাম',
                'designation' => 'পরিচালক, প্রগতি কোচিং সেন্টার',
                'message' => 'অভিভাবক পোর্টালের জন্য আমাদের শিক্ষার্থীদের ফি ব্যবস্থাপনা এখন অনেক স্বচ্ছ ও পেশাদার হয়েছে।',
                'rating' => 5,
                'photo' => 'https://i.pravatar.cc/100?img=12',
            ],
            [
                'name' => 'নুসরাত সুলতানা',
                'designation' => 'হিসাবরক্ষক, সিলেট',
                'message' => 'ইউনিক পেমেন্ট লিংকের কারণে অভিভাবকরা কোনো ঝামেলা ছাড়াই বাংলা QR বা নগদের মাধ্যমে ফি পরিশোধ করতে পারেন।',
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
