<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Kelas
        foreach (['X IPA 1', 'X IPA 2', 'XI IPA 1', 'XI IPS 1', 'XII IPA 1'] as $className) {
            SchoolClass::firstOrCreate(['class_name' => $className]);
        }

        // Mata pelajaran
        $subjects = [];
        foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika', 'Informatika'] as $name) {
            $subjects[$name] = Subject::firstOrCreate(['name' => $name]);
        }

        // Guru (nama => mapel yang diampu)
        $teachers = [
            'Guru Pengajar'   => 'Matematika',
            'Budi Santoso'    => 'Fisika',
            'Siti Rahayu'     => 'Bahasa Indonesia',
            'Andi Prasetyo'   => 'Informatika',
        ];
        foreach ($teachers as $teacherName => $subjectName) {
            Teacher::firstOrCreate(
                ['name' => $teacherName],
                ['subject_id' => $subjects[$subjectName]->id]
            );
        }
    }
}