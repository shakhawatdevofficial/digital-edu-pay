<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InstituteParentSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::whereNotNull('user_id')->get();
        $password = Hash::make('password');

        $parentImages = collect(glob(public_path('assets/images/parents/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [])
            ->sort()
            ->map(fn ($path) => 'assets/images/parents/' . basename($path))
            ->values()
            ->all();
        $imageCount = count($parentImages);

        $maleFirstNames = [
            'Md. Rafiqul', 'Md. Kamrul', 'Md. Tariqul', 'Md. Shahidul', 'Md. Nazmul',
            'Md. Jahangir', 'Md. Mizanur', 'Md. Ashraful', 'Md. Saifuddin', 'Md. Habibur',
            'Md. Rezaul', 'Md. Monirul', 'Md. Mahbubur', 'Md. Shafiqul', 'Md. Aminul',
            'Md. Mostafizur', 'Md. Anwarul', 'Md. Farukul', 'Md. Delwar', 'Md. Zakir',
            'Abdul', 'Abul', 'Fazlul', 'Nurul', 'Sirajul', 'Ataur', 'Lutfar', 'Motiur',
            'Golam', 'Kazi', 'Sheikh', 'Syed', 'Humayun', 'Anisur', 'Badrul',
        ];

        $femaleFirstNames = [
            'Farhana', 'Nasrin', 'Shamima', 'Taslima', 'Rokeya', 'Sultana', 'Hasina',
            'Khaleda', 'parvin', 'Rehana', 'Salma', 'Shirin', 'Nargis', 'Rasheda',
            'Mousumi', 'Sharmin', 'Sabina', 'Tahmina', 'Jahanara', 'Anwara', 'Monowara',
            'Bilkis', 'Ferdousi', 'Hosneara', 'Kohinoor', 'Laila', 'Mahmuda', 'Nusrat',
        ];

        $lastNames = [
            'Islam', 'Rahman', 'Ahmed', 'Hossain', 'Hasan', 'Karim', 'Chowdhury',
            'Siddiqui', 'Bhuiyan', 'Talukder', 'Sarkar', 'Khan', 'Mia', 'Uddin',
            'Akter', 'Begum', 'Yasmin', 'Khatun', 'Nahar', 'Haque', 'Alam', 'Kabir',
            'Mahmud', 'Molla', 'Patwary', 'Biswas', 'Mondol', 'Howlader', 'Mazumder',
        ];

        $operators = ['017', '018', '019', '016', '015', '013'];
        $domains = ['gmail.com', 'yahoo.com', 'outlook.com'];

        $phoneCounter = 10000000;

        foreach ($institutions as $instIndex => $institution) {
            $existingCount = User::where('role', 'parent')
                ->where('school_id', $institution->user_id)
                ->count();

            $targetCount = rand(200, 250);
            $toCreate = max(0, $targetCount - $existingCount);

            $rows = [];
            $now = now();

            for ($i = 1; $i <= $toCreate; $i++) {
                $isMale = ($i % 2 === 1);
                $first = $isMale
                    ? $maleFirstNames[array_rand($maleFirstNames)]
                    : ucfirst($femaleFirstNames[array_rand($femaleFirstNames)]);
                $last = $lastNames[array_rand($lastNames)];
                $fullName = "{$first} {$last}";

                $slug = Str::slug($first . '.' . $last, '.');
                $email = "{$slug}.{$institution->id}.{$i}@" . $domains[array_rand($domains)];

                $phoneCounter++;
                $op = $operators[array_rand($operators)];
                $phone = $op . str_pad((string) $phoneCounter, 8, '0', STR_PAD_LEFT);

                $rows[] = [
                    'name' => $fullName,
                    'email' => $email,
                    'phone' => $phone,
                    'photo' => $imageCount > 0 ? $parentImages[($i - 1) % $imageCount] : null,
                    'password' => $password,
                    'role' => 'parent',
                    'school_id' => $institution->user_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($rows) === 100) {
                    User::insertOrIgnore($rows);
                    $rows = [];
                }
            }

            if (! empty($rows)) {
                User::insertOrIgnore($rows);
            }
        }

        if ($imageCount > 0) {
            User::where('role', 'parent')
                ->where(function ($q) {
                    $q->whereNull('photo')->orWhere('photo', '');
                })
                ->chunkById(200, function ($parents) use ($parentImages, $imageCount) {
                    foreach ($parents as $index => $parent) {
                        $parent->update(['photo' => $parentImages[$parent->id % $imageCount]]);
                    }
                });
        }
    }
}
