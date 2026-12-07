<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $teacher1 = User::where('email', 'teacher1@school.com')->first()->id;
        $teacher2 = User::where('email', 'teacher2@school.com')->first()->id;

        ClassRoom::create(['name' => 'JHS 1A', 'level' => 'JHS1', 'teacher_id' => $teacher1]);
        ClassRoom::create(['name' => 'JHS 2A', 'level' => 'JHS2', 'teacher_id' => $teacher2]);
        ClassRoom::create(['name' => 'JHS 3A', 'level' => 'JHS3', 'teacher_id' => $teacher1]);
    }
}