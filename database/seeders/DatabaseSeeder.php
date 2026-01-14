<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create doctors
        User::factory()->doctor()->create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'doctor@example.com',
            'password' => Hash::make('password'),
        ]);

        User::factory()->doctor()->count(2)->create();

        // Create pharmacists
        User::factory()->pharmacist()->create([
            'name' => 'Apt. Siti Nurhaliza',
            'email' => 'pharmacist@example.com',
            'password' => Hash::make('password'),
        ]);

        User::factory()->pharmacist()->count(2)->create();

        // Create patients
        Patient::factory()->count(10)->create();
    }
}
