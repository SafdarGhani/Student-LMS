<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate courses & pivot table
        Course::truncate();
        DB::table('course_student')->truncate(); // pivot table name

        // Enable foreign key checks again
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Fixed courses
        $courses = [
            ['name' => 'Mathmetics', 'description' => 'Basic Math Course', 'max_seats' => 30],
            ['name' => 'Physics', 'description' => 'Intro to Physics', 'max_seats' => 25],
            ['name' => 'Chemistry', 'description' => 'Organic & Inorganic', 'max_seats' => 20],
            ['name' => 'Computer Science', 'description' => 'Programming Fundamentals', 'max_seats' => 15],
            ['name' => 'English', 'description' => 'English Language Course', 'max_seats' => 35],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }

        // Assign Students Random Courses
        $allStudents = Student::all();
        $allCourses = Course::all();

        foreach ($allStudents as $student) {
            $randomCourses = $allCourses->random(rand(1, 3))->pluck('id')->toArray();

            $student->courses()->attach($randomCourses, [
                'registered_at' => now(),
            ]);
        }

    }
}
