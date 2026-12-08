<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ClassModel;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            // Grade X
            ['name' => 'X IPA 1', 'grade' => 'X', 'major' => 'IPA', 'academic_year' => '2024/2025'],
            ['name' => 'X IPS 1', 'grade' => 'X', 'major' => 'IPS', 'academic_year' => '2024/2025'],
            // Grade XI
            ['name' => 'XI IPA 1', 'grade' => 'XI', 'major' => 'IPA', 'academic_year' => '2024/2025'],
            ['name' => 'XI IPS 1', 'grade' => 'XI', 'major' => 'IPS', 'academic_year' => '2024/2025'],
            // Grade XII
            ['name' => 'XII IPA 1', 'grade' => 'XII', 'major' => 'IPA', 'academic_year' => '2024/2025'],
            ['name' => 'XII IPS 1', 'grade' => 'XII', 'major' => 'IPS', 'academic_year' => '2024/2025'],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }
    }
}
