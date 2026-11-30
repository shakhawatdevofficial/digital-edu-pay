<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@digitaledupay.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'School Admin',
                'email' => 'school@digitaledupay.com',
                'password' => Hash::make('password'),
                'role' => 'school',
            ],
            [
                'name' => 'Parent User',
                'email' => 'parent@digitaledupay.com',
                'password' => Hash::make('password'),
                'role' => 'parent',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
