<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $class1 = ClassRoom::where('name', 'JHS 1A')->first()->id;
        $parent1 = User::where('email', 'parent1@school.com')->first()->id;
        $parent2 = User::where('email', 'parent2@school.com')->first()->id;

        // Student 1 (Linked to Parent 1)
        Student::create([
            'admission_no' => 'ADM001',
            'first_name' => 'Kojo',
            'last_name' => 'Annan',
            'gender' => 'male',
            'class_id' => $class1,
            'parent_id' => $parent1,
        ]);

        // Student 2 (Linked to Parent 2)
        Student::create([
            'admission_no' => 'ADM002',
            'first_name' => 'Esi',
            'last_name' => 'Osei',
            'gender' => 'female',
            'class_id' => $class1,
            'parent_id' => $parent2,
        ]);
    }
}