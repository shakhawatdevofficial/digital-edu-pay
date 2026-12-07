<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            PlanSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            InstitutionTypeSeeder::class,
            InstitutionCategorySeeder::class,
            ImpactStatSeeder::class,
            FeatureSeeder::class,
            HowItWorkSeeder::class,
            NavbarItemSeeder::class,
            BannerSettingSeeder::class,
            DashboardPreviewSeeder::class,
            DgePaySettingSeeder::class,
            FooterSettingSeeder::class,

            // --- Demo Data ---
            InstitutionSeeder::class,
            InstituteAcademicSeeder::class,
            InstituteParentSeeder::class,
            InstituteStudentSeeder::class,
        ]);
    }
}
