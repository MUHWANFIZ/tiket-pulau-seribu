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
                'name' => 'Admin Pelabuhan',
                'email' => 'admin@pulauseribu.test',
                'no_hp' => '081200000001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Pengelola Kapal',
                'email' => 'pengelola@pulauseribu.test',
                'no_hp' => '081200000002',
                'password' => Hash::make('password'),
                'role' => 'pengelola',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Budi Wisatawan',
                'email' => 'wisatawan@pulauseribu.test',
                'no_hp' => '081200000003',
                'password' => Hash::make('password'),
                'role' => 'wisatawan',
                'email_verified_at' => now(),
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
