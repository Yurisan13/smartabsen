<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['nip' => '198501012010011001', 'name' => 'Dr. Agus Hermawan, M.Pd.', 'email' => 'agus@smartabsen.sch.id', 'phone' => '08112345678', 'subject' => 'Matematika', 'position' => 'Kepala Sekolah', 'employee_type' => 'pns', 'gender' => 'L', 'birth_date' => '1985-01-01', 'join_date' => '2010-01-01'],
            ['nip' => '198702152012021002', 'name' => 'Dra. Sri Wahyuni, M.Si.', 'email' => 'sri@smartabsen.sch.id', 'phone' => '08112345679', 'subject' => 'Fisika', 'position' => 'Wakil Kepala Sekolah', 'employee_type' => 'pns', 'gender' => 'P', 'birth_date' => '1987-02-15', 'join_date' => '2012-02-01'],
            ['nip' => '199003202015031003', 'name' => 'Ir. Bambang Suryanto, S.Pd.', 'email' => 'bambang@smartabsen.sch.id', 'phone' => '08112345680', 'subject' => 'Biologi', 'position' => 'Guru', 'employee_type' => 'pns', 'gender' => 'L', 'birth_date' => '1990-03-20', 'join_date' => '2015-03-01'],
            ['nip' => '199205102016041004', 'name' => 'Drs. Eko Prasetyo, M.Pd.', 'email' => 'eko@smartabsen.sch.id', 'phone' => '08112345681', 'subject' => 'Kimia', 'position' => 'Guru', 'employee_type' => 'pns', 'gender' => 'L', 'birth_date' => '1992-05-10', 'join_date' => '2016-04-01'],
            ['nip' => '198808122014051005', 'name' => 'Siti Aminah, S.Pd., M.Hum.', 'email' => 'siti.aminah@smartabsen.sch.id', 'phone' => '08112345682', 'subject' => 'Bahasa Indonesia', 'position' => 'Wali Kelas', 'employee_type' => 'pns', 'gender' => 'P', 'birth_date' => '1988-08-12', 'join_date' => '2014-05-01'],
            ['nip' => 'HON1995061501', 'name' => 'Andi Wijaya, S.Pd.', 'email' => 'andi@smartabsen.sch.id', 'phone' => '08112345683', 'subject' => 'Bahasa Inggris', 'position' => 'Guru', 'employee_type' => 'honorer', 'gender' => 'L', 'birth_date' => '1995-06-15', 'join_date' => '2020-07-01'],
            ['nip' => 'HON1993090802', 'name' => 'Maya Sari, S.Pd.', 'email' => 'maya@smartabsen.sch.id', 'phone' => '08112345684', 'subject' => 'Sejarah', 'position' => 'Guru', 'employee_type' => 'honorer', 'gender' => 'P', 'birth_date' => '1993-09-08', 'join_date' => '2019-08-01'],
            ['nip' => '199107182017061006', 'name' => 'Hendra Gunawan, S.Kom.', 'email' => 'hendra@smartabsen.sch.id', 'phone' => '08112345685', 'subject' => 'Informatika', 'position' => 'Guru', 'employee_type' => 'pns', 'gender' => 'L', 'birth_date' => '1991-07-18', 'join_date' => '2017-06-01'],
            ['nip' => 'KTR1994112203', 'name' => 'Rina Kusuma, S.Pd.', 'email' => 'rina@smartabsen.sch.id', 'phone' => '08112345686', 'subject' => 'Ekonomi', 'position' => 'Guru', 'employee_type' => 'kontrak', 'gender' => 'P', 'birth_date' => '1994-11-22', 'join_date' => '2021-01-01'],
            ['nip' => 'HON1992040504', 'name' => 'Fajar Nugraha, S.Pd.', 'email' => 'fajar@smartabsen.sch.id', 'phone' => '08112345687', 'subject' => 'Penjaskes', 'position' => 'Guru', 'employee_type' => 'honorer', 'gender' => 'L', 'birth_date' => '1992-04-05', 'join_date' => '2018-03-01'],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create([
                'nip' => $teacher['nip'],
                'name' => $teacher['name'],
                'email' => $teacher['email'],
                'phone' => $teacher['phone'],
                'subject' => $teacher['subject'],
                'position' => $teacher['position'],
                'employee_type' => $teacher['employee_type'],
                'gender' => $teacher['gender'],
                'birth_date' => $teacher['birth_date'],
                'join_date' => $teacher['join_date'],
                'address' => 'Jl. Guru No. ' . rand(1, 50) . ', Jakarta',
                'status' => 'active',
            ]);
        }
    }
}
