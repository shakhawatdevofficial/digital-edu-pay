<?php

namespace Database\Seeders;

use App\Models\InstitutionCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InstitutionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'School', 'status' => true],
            ['name' => 'College', 'status' => true],
            ['name' => 'Madrasa', 'status' => true],
            ['name' => 'University', 'status' => true],
            ['name' => 'Coaching Center', 'status' => true],
            ['name' => 'Kindergarten', 'status' => true],
        ];

        foreach ($categories as $category) {
            InstitutionCategory::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'status' => $category['status'],
                ]
            );
        }
    }
}
