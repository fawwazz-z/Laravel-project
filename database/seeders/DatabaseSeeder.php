<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Guardian;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Subject;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       //Student::factory(10)->create();
    //    Guardian::factory(10)->create();
    // $this->call(GuardianSeeder::class);
        // Classroom::factory(10)
        // ->hasStudents(5)
        // ->create();

        Subject::factory(5)
        ->hasTeachers() 
        ->create();
    }
}
