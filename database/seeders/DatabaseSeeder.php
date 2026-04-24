<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Staff
        $staffUser = \App\Models\User::factory()->create([
            'name' => 'Staff Petugas',
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        \App\Models\Staff::create([
            'user_id' => $staffUser->id,
            'name' => $staffUser->name,
        ]);

        // SPP and Class for Student
        $spp = \App\Models\Spp::create([
            'year' => 2026,
            'nominal' => 500000,
        ]);

        $class = \App\Models\SchoolClass::create([
            'name' => 'XII RPL 1',
            'competency_skills' => 'Rekayasa Perangkat Lunak',
        ]);

        // Student
        $studentUser = \App\Models\User::factory()->create([
            'name' => 'Student Siswa',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        \App\Models\Student::create([
            'nisn' => '1234567890',
            'nis' => '12345678',
            'user_id' => $studentUser->id,
            'name' => $studentUser->name,
            'class_id' => $class->id,
            'address' => 'Jl. Contoh Alamat No. 123',
            'phone_number' => '081234567890',
            'spp_id' => $spp->id,
        ]);
    }
}
