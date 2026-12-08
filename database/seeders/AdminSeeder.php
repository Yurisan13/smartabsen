<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin SmartAbsen',
            'email' => 'admin@smartabsen.sch.id',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Optional: Create operator user
        User::create([
            'name' => 'Operator SmartAbsen',
            'email' => 'operator@smartabsen.sch.id',
            'password' => Hash::make('Operator123!'),
            'role' => 'operator',
            'email_verified_at' => now(),
        ]);
    }
}
