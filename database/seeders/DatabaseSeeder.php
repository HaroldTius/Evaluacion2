<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'ana@example.com'],
            ['name' => 'Ana Pérez', 'password' => 'password123'],
        );

        User::firstOrCreate(
            ['email' => 'luis@example.com'],
            ['name' => 'Luis Soto', 'password' => 'password123'],
        );

        $programming = Course::firstOrCreate(
            ['title' => 'Programación I'],
            ['category' => 'Informática', 'description' => 'Fundamentos de programación.', 'price' => 15000, 'duration' => '1 semestre', 'lessons' => 32],
        );

        $databases = Course::firstOrCreate(
            ['title' => 'Bases de Datos'],
            ['category' => 'Informática', 'description' => 'Modelamiento y SQL.', 'price' => 18000, 'duration' => '1 semestre', 'lessons' => 30],
        );

        Course::firstOrCreate(
            ['title' => 'Cálculo II'],
            ['category' => 'Matemáticas', 'price' => 12000, 'is_active' => false],
        );

        $programming->materials()->firstOrCreate(
            ['title' => 'Guía 1: Variables y ciclos'],
            ['type' => 'guia', 'file_url' => 'https://example.com/guia-1.pdf'],
        );

        $databases->materials()->firstOrCreate(
            ['title' => 'Certamen 1'],
            ['type' => 'certamen', 'file_url' => 'https://example.com/certamen-1.pdf'],
        );

        Enrollment::firstOrCreate(['user_id' => $student->id, 'course_id' => $programming->id]);
    }
}
