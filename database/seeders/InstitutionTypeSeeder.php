<?php

namespace Database\Seeders;

use App\Models\InstitutionType;
use Illuminate\Database\Seeder;

class InstitutionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InstitutionType::query()->delete();

        $items = [
            [
                'title' => 'স্কুল',
                'description' => 'ক্লাস ও সেকশনভিত্তিক মাসিক টিউশন ফি, পরীক্ষার ফি এবং তাৎক্ষণিক SMS রিসিট।',
                'image' => 'assets/images/institute_types/school.png',
                'icon' => 'school',
                'color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'title' => 'কলেজ',
                'description' => 'সহজ ভর্তি ফি, বিভাগভিত্তিক হিসাব এবং স্বয়ংক্রিয় বকেয়া রিমাইন্ডার।',
                'image' => 'assets/images/institute_types/college.png',
                'icon' => 'landmark',
                'color' => 'emerald',
                'sort_order' => 2,
            ],
            [
                'title' => 'মাদ্রাসা',
                'description' => 'স্বচ্ছ আয়-ব্যয়ের হিসাব, অফলাইন ক্যাশ এন্ট্রি এবং মাসিক অডিট রিপোর্ট।',
                'image' => 'assets/images/institute_types/madrasa.png',
                'icon' => 'building-2',
                'color' => 'emerald',
                'sort_order' => 3,
            ],
            [
                'title' => 'বিশ্ববিদ্যালয়',
                'description' => 'ব্যাচভিত্তিক মাসিক ফি কালেকশন, অভিভাবক পোর্টাল এবং দ্রুত অনলাইন পেমেন্ট।',
                'image' => 'assets/images/institute_types/university.png',
                'icon' => 'presentation',
                'color' => 'emerald',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            InstitutionType::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
