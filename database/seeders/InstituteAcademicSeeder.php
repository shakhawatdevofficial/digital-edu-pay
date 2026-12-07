<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\SchoolClass;
use App\Models\StudentGroup;
use Illuminate\Database\Seeder;

class InstituteAcademicSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::with('category')->get();

        foreach ($institutions as $institution) {
            if (! $institution->user_id) {
                continue;
            }

            $categoryName = strtolower($institution->category?->name ?? $institution->type ?? 'school');

            $classes = $this->classesForCategory($categoryName);
            foreach ($classes as $classData) {
                SchoolClass::firstOrCreate(
                    [
                        'user_id' => $institution->user_id,
                        'institution_id' => $institution->id,
                        'name' => $classData['name'],
                        'section' => $classData['section'],
                    ],
                    [
                        'monthly_fee' => $classData['monthly_fee'],
                        'status' => true,
                    ]
                );
            }

            $groups = $this->groupsForCategory($categoryName);
            foreach ($groups as $groupData) {
                StudentGroup::firstOrCreate(
                    [
                        'user_id' => $institution->user_id,
                        'institution_id' => $institution->id,
                        'name' => $groupData['name'],
                    ],
                    [
                        'discount_type' => $groupData['discount_type'],
                        'discount_amount' => $groupData['discount_amount'],
                    ]
                );
            }
        }
    }

    private function classesForCategory(string $category): array
    {
        if (str_contains($category, 'kindergarten')) {
            return [
                ['name' => 'Play', 'section' => 'A', 'monthly_fee' => 1200],
                ['name' => 'Nursery', 'section' => 'A', 'monthly_fee' => 1300],
                ['name' => 'KG', 'section' => 'A', 'monthly_fee' => 1400],
                ['name' => 'Class 1', 'section' => 'A', 'monthly_fee' => 1500],
                ['name' => 'Class 2', 'section' => 'A', 'monthly_fee' => 1550],
                ['name' => 'Class 3', 'section' => 'A', 'monthly_fee' => 1600],
                ['name' => 'Class 4', 'section' => 'A', 'monthly_fee' => 1650],
                ['name' => 'Class 5', 'section' => 'A', 'monthly_fee' => 1700],
            ];
        }

        if (str_contains($category, 'university')) {
            return [
                ['name' => 'Batch-2025', 'section' => 'CSE', 'monthly_fee' => 4500],
                ['name' => 'Batch-2026', 'section' => 'CSE', 'monthly_fee' => 4800],
                ['name' => 'Batch-2026', 'section' => 'BBA', 'monthly_fee' => 4200],
                ['name' => 'Batch-2026', 'section' => 'EEE', 'monthly_fee' => 4600],
                ['name' => 'Batch-2026', 'section' => 'English', 'monthly_fee' => 3800],
            ];
        }

        if (str_contains($category, 'college')) {
            return [
                ['name' => 'HSC 1st Year', 'section' => 'Science', 'monthly_fee' => 2500],
                ['name' => 'HSC 1st Year', 'section' => 'Business', 'monthly_fee' => 2200],
                ['name' => 'HSC 1st Year', 'section' => 'Humanities', 'monthly_fee' => 2000],
                ['name' => 'HSC 2nd Year', 'section' => 'Science', 'monthly_fee' => 2500],
                ['name' => 'HSC 2nd Year', 'section' => 'Business', 'monthly_fee' => 2200],
                ['name' => 'HSC 2nd Year', 'section' => 'Humanities', 'monthly_fee' => 2000],
            ];
        }

        if (str_contains($category, 'madrasa')) {
            return [
                ['name' => 'Ibtidayi Class 1', 'section' => 'A', 'monthly_fee' => 800],
                ['name' => 'Ibtidayi Class 3', 'section' => 'A', 'monthly_fee' => 900],
                ['name' => 'Ibtidayi Class 5', 'section' => 'A', 'monthly_fee' => 1000],
                ['name' => 'Dakhil Class 6', 'section' => 'A', 'monthly_fee' => 1200],
                ['name' => 'Dakhil Class 8', 'section' => 'A', 'monthly_fee' => 1300],
                ['name' => 'Dakhil Class 10', 'section' => 'A', 'monthly_fee' => 1500],
                ['name' => 'Alim 1st Year', 'section' => 'A', 'monthly_fee' => 1800],
                ['name' => 'Alim 2nd Year', 'section' => 'A', 'monthly_fee' => 1800],
            ];
        }

        if (str_contains($category, 'coaching') || str_contains($category, 'training')) {
            return [
                ['name' => 'Morning Batch', 'section' => 'A', 'monthly_fee' => 2000],
                ['name' => 'Afternoon Batch', 'section' => 'B', 'monthly_fee' => 2000],
                ['name' => 'Evening Batch', 'section' => 'C', 'monthly_fee' => 2200],
            ];
        }

        // Default: School (Class 1 to Class 10)
        $schoolClasses = [];
        for ($i = 1; $i <= 10; $i++) {
            $schoolClasses[] = [
                'name' => "Class {$i}",
                'section' => 'A',
                'monthly_fee' => 1000 + ($i * 150),
            ];
        }

        return $schoolClasses;
    }

    private function groupsForCategory(string $category): array
    {
        if (str_contains($category, 'university') || str_contains($category, 'college')) {
            return [
                ['name' => 'Merit Scholarship', 'discount_type' => 'percentage', 'discount_amount' => 50],
                ['name' => 'Freedom Fighter Quota', 'discount_type' => 'percentage', 'discount_amount' => 100],
                ['name' => 'Need-Based Aid', 'discount_type' => 'percentage', 'discount_amount' => 30],
            ];
        }

        return [
            ['name' => 'Merit / Medhabi', 'discount_type' => 'percentage', 'discount_amount' => 25],
            ['name' => 'Scholarship', 'discount_type' => 'percentage', 'discount_amount' => 50],
            ['name' => 'Poor / Financial Aid', 'discount_type' => 'percentage', 'discount_amount' => 100],
            ['name' => 'Sibling Discount', 'discount_type' => 'flat', 'discount_amount' => 300],
        ];
    }
}
