<?php

namespace Database\Seeders;

use App\Models\DashboardPreview;
use Illuminate\Database\Seeder;

class DashboardPreviewSeeder extends Seeder
{
    public function run(): void
    {
        DashboardPreview::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'এক নজরে আপনার প্রতিষ্ঠানের হিসাব',
                'description' => 'ড্যাশবোর্ডে এক নজরে দেখুন শিক্ষার্থী সংখ্যা, আদায়, বকেয়া, মাসভিত্তিক সংগ্রহের গ্রাফ এবং সাম্প্রতিক লেনদেন।',
                'highlights' => [
                    'রিয়েল-টাইম ফি সংগ্রহের চিত্র',
                    'আদায় ও বকেয়ার সারসংক্ষেপ',
                    'মাসভিত্তিক অ্যানালিটিক্স ও গ্রাফ',
                    'সাম্প্রতিক পেমেন্ট ও স্ট্যাটাস',
                    'ক্লাস ও সেকশনভিত্তিক বকেয়া তালিকা',
                    'স্বয়ংক্রিয় আয়-ব্যয়ের লেজার ও রিপোর্ট',
                    'তাৎক্ষণিক QR রিসিট ও PDF এক্সপোর্ট',
                ],
                'image' => 'assets/images/take a look.png',
            ]
        );
    }
}
