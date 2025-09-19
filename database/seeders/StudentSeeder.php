<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;


class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate related tables
        Student::truncate();

        // Enable foreign key checks again
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        // Create 20 Students with linked Users
        for ($i = 1; $i <= 20; $i++) {
            $user = User::create([
                'name' => 'Student' . $i,
                'email' => 'student' . $i . '@example.com',
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('student');

            Student::create([
                'user_id' => $user->id,
                'roll_number' => 'RN' . str_pad($i, 3, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
