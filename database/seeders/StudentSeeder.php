<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\ClassModel;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = ClassModel::all();
        
        $students = [
            // X IPA 1
            ['nisn' => '0012345678', 'name' => 'Ahmad Rizki Pratama', 'gender' => 'L', 'birth_date' => '2008-01-15'],
            ['nisn' => '0012345679', 'name' => 'Siti Nurhaliza', 'gender' => 'P', 'birth_date' => '2008-03-22'],
            ['nisn' => '0012345680', 'name' => 'Budi Santoso', 'gender' => 'L', 'birth_date' => '2008-05-10'],
            // X IPS 1
            ['nisn' => '0012345681', 'name' => 'Dewi Lestari', 'gender' => 'P', 'birth_date' => '2008-02-28'],
            ['nisn' => '0012345682', 'name' => 'Eko Prasetyo', 'gender' => 'L', 'birth_date' => '2008-07-14'],
            // XI IPA 1
            ['nisn' => '0012345683', 'name' => 'Fitri Handayani', 'gender' => 'P', 'birth_date' => '2007-04-05'],
            ['nisn' => '0012345684', 'name' => 'Gunawan Wibowo', 'gender' => 'L', 'birth_date' => '2007-06-18'],
            ['nisn' => '0012345685', 'name' => 'Hesti Rahayu', 'gender' => 'P', 'birth_date' => '2007-08-30'],
            // XI IPS 1
            ['nisn' => '0012345686', 'name' => 'Irfan Hakim', 'gender' => 'L', 'birth_date' => '2007-09-12'],
            ['nisn' => '0012345687', 'name' => 'Jasmine Putri', 'gender' => 'P', 'birth_date' => '2007-11-25'],
            // XII IPA 1
            ['nisn' => '0012345688', 'name' => 'Kevin Pratama', 'gender' => 'L', 'birth_date' => '2006-01-08'],
            ['nisn' => '0012345689', 'name' => 'Linda Sari', 'gender' => 'P', 'birth_date' => '2006-03-17'],
            ['nisn' => '0012345690', 'name' => 'Muhammad Farhan', 'gender' => 'L', 'birth_date' => '2006-05-20'],
            // XII IPS 1
            ['nisn' => '0012345691', 'name' => 'Nadia Permata', 'gender' => 'P', 'birth_date' => '2006-07-03'],
            ['nisn' => '0012345692', 'name' => 'Oscar Wijaya', 'gender' => 'L', 'birth_date' => '2006-10-28'],
        ];

        foreach ($students as $index => $student) {
            $classIndex = floor($index / 2.5); // Distribute across classes
            $classId = $classes[$classIndex % $classes->count()]->id_kelas;
            
            Student::create([
                'nisn' => $student['nisn'],
                'name' => $student['name'],
                'class_id' => $classId,
                'major' => $classes->firstWhere('id_kelas', $classId)->major,
                'academic_year' => '2024/2025',
                'birth_date' => $student['birth_date'],
                'gender' => $student['gender'],
                'parent_phone' => '081' . rand(1000000000, 9999999999),
                'student_phone' => rand(0, 1) ? '085' . rand(1000000000, 9999999999) : null,
                'address' => 'Jl. Contoh No. ' . rand(1, 100) . ', Jakarta',
                'status' => 'active',
            ]);
        }
    }
}
