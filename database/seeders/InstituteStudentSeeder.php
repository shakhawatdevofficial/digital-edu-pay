<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentGroup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstituteStudentSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::whereNotNull('user_id')->get();

        $studentImages = collect(glob(public_path('assets/images/students/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [])
            ->sort()
            ->map(fn ($path) => 'assets/images/students/' . basename($path))
            ->values()
            ->all();
        $imageCount = count($studentImages);

        $firstNames = [
            'Tanvir', 'Nafis', 'Arafat', 'Sabbir', 'Mehedi', 'Rakibul', 'Tanjim', 'Farhan',
            'Nusrat', 'Tasnim', 'Jannatul', 'Sumaiya', 'Sadia', 'Nabila', 'Lamia', 'humaira',
            'Fahim', 'Shafin', 'Mahir', 'Zayed', 'Tawsif', 'Rifat', 'Sakib', 'Ashik',
            'Maliha', 'Tisha', 'Muntaha', 'Fabiha', 'Anika', 'Raisa', 'Samira', 'Nafisa',
        ];

        $lastNames = [
            'Ahmed', 'Rahman', 'Islam', 'Hossain', 'Hasan', 'Karim', 'Chowdhury',
            'Siddiqui', 'Bhuiyan', 'Talukder', 'Sarkar', 'Khan', 'Akter', 'Tabassum',
            'Jahan', 'Ferdous', 'Mahmud', 'Alam', 'Kabir', 'Haque',
        ];

        $now = now();

        foreach ($institutions as $institution) {
            $classes = SchoolClass::where('institution_id', $institution->id)->get();
            if ($classes->isEmpty()) {
                continue;
            }

            $parentIds = User::where('role', 'parent')
                ->where('school_id', $institution->user_id)
                ->pluck('id')
                ->values()
                ->all();

            $groupIds = StudentGroup::where('institution_id', $institution->id)
                ->pluck('id')
                ->values()
                ->all();

            $parentCount = count($parentIds);
            $parentIndex = 0;

            foreach ($classes as $class) {
                $existingCount = Student::where('school_class_id', $class->id)->count();
                $targetCount = rand(20, 25);

                if ($existingCount >= $targetCount) {
                    continue;
                }

                $pivotRows = [];

                for ($roll = $existingCount + 1; $roll <= $targetCount; $roll++) {
                    $first = ucfirst($firstNames[array_rand($firstNames)]);
                    $last = $lastNames[array_rand($lastNames)];

                    // ~30% students get a student group, ~70% regular
                    $groupId = (! empty($groupIds) && rand(1, 10) <= 3)
                        ? $groupIds[array_rand($groupIds)]
                        : null;

                    $student = Student::create([
                        'user_id' => $institution->user_id,
                        'institution_id' => $institution->id,
                        'school_class_id' => $class->id,
                        'student_group_id' => $groupId,
                        'name' => "{$first} {$last}",
                        'roll_number' => (string) $roll,
                        'photo' => $imageCount > 0 ? $studentImages[($roll - 1) % $imageCount] : null,
                    ]);

                    if ($parentCount > 0) {
                        $primaryParentId = $parentIds[$parentIndex % $parentCount];
                        $parentIndex++;

                        $pivotRows[] = [
                            'student_id' => $student->id,
                            'parent_id' => $primaryParentId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        // ~35% students get a 2nd parent (max 2 parents per student)
                        if ($parentCount > 1 && rand(1, 100) <= 35) {
                            $secondParentId = $parentIds[($parentIndex + rand(1, $parentCount - 1)) % $parentCount];
                            if ($secondParentId !== $primaryParentId) {
                                $pivotRows[] = [
                                    'student_id' => $student->id,
                                    'parent_id' => $secondParentId,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }
                }

                if (! empty($pivotRows)) {
                    DB::table('parent_student')->insertOrIgnore($pivotRows);
                }
            }

            // Ensure ~35% of existing single-parent students also get a 2nd parent
            if ($parentCount > 1) {
                $singleParentStudents = Student::where('institution_id', $institution->id)
                    ->withCount('parents')
                    ->having('parents_count', '=', 1)
                    ->with('parents:id')
                    ->get();

                $extraPivots = [];
                foreach ($singleParentStudents as $st) {
                    if (rand(1, 100) <= 35) {
                        $existingParentId = $st->parents->first()?->id;
                        $secondParentId = $parentIds[array_rand($parentIds)];
                        if ($secondParentId !== $existingParentId) {
                            $extraPivots[] = [
                                'student_id' => $st->id,
                                'parent_id' => $secondParentId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        }
                    }
                }

                if (! empty($extraPivots)) {
                    foreach (array_chunk($extraPivots, 200) as $chunk) {
                        DB::table('parent_student')->insertOrIgnore($chunk);
                    }
                }
            }
        }

        if ($imageCount > 0) {
            Student::where(function ($q) {
                $q->whereNull('photo')->orWhere('photo', '');
            })->chunkById(200, function ($students) use ($studentImages, $imageCount) {
                foreach ($students as $student) {
                    $student->update(['photo' => $studentImages[$student->id % $imageCount]]);
                }
            });
        }
    }
}
