<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ajiralink.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create sample job seekers
        $jobSeekers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
            ],
            [
                'name' => 'Peter Johnson',
                'email' => 'peter@example.com',
            ],
        ];

        foreach ($jobSeekers as $seeker) {
            $user = User::create([
                ...$seeker,
                'password' => bcrypt('password'),
                'phone_number' => '07' . rand(10000000, 99999999),
                'role' => 'job_seeker',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            Profile::create([
                'user_id' => $user->id,
                'first_name' => explode(' ', $user->name)[0],
                'last_name' => explode(' ', $user->name)[1] ?? 'User',
                'county' => 'Nairobi',
                'gender' => rand(0, 1) ? 'male' : 'female',
                'date_of_birth' => now()->subYears(rand(20, 40)),
            ]);
        }
    }
}
