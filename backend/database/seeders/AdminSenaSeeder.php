<?php

namespace Database\Seeders;

use App\Models\Apprentice;
use App\Models\Area;
use App\Models\Computer;
use App\Models\Course;
use App\Models\Course_teacher;
use App\Models\Teacher;
use App\Models\Training_center;
use Illuminate\Database\Seeder;

class AdminSenaSeeder extends Seeder
{
    /**
     * Datos mínimos para probar todos los endpoints GET (y el resto del CRUD).
     * Es seguro ejecutarlo varias veces: usa firstOrCreate.
     */
    public function run(): void
    {
        $area = Area::firstOrCreate(
            ['name' => 'Desarrollo de software'],
        );

        $otraArea = Area::firstOrCreate(
            ['name' => 'Electromecánica'],
        );

        $center = Training_center::firstOrCreate(
            ['name' => 'Centro de formación SENA'],
            ['location' => 'Bogotá'],
        );

        $teacher = Teacher::firstOrCreate(
            ['email' => 'ana@sena.edu.co'],
            [
                'name' => 'Ana Pérez',
                'area_id' => $area->id,
                'training_center_id' => $center->id,
            ],
        );

        $otroTeacher = Teacher::firstOrCreate(
            ['email' => 'carlos@sena.edu.co'],
            [
                'name' => 'Carlos López',
                'area_id' => $otraArea->id,
                'training_center_id' => $center->id,
            ],
        );

        $course = Course::firstOrCreate(
            ['course_number' => '001'],
            [
                'day' => 'Lunes',
                'area_id' => $area->id,
                'training_center_id' => $center->id,
            ],
        );

        Course_teacher::firstOrCreate([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
        ]);
        Course_teacher::firstOrCreate([
            'course_id' => $course->id,
            'teacher_id' => $otroTeacher->id,
        ]);

        $computer = Computer::firstOrCreate(
            ['number' => 'PC-01'],
            ['brand' => 'Lenovo'],
        );

        Computer::firstOrCreate(
            ['number' => 'PC-02'],
            ['brand' => 'HP'],
        );

        Apprentice::firstOrCreate(
            ['email' => 'juan@example.com'],
            [
                'name' => 'Juan Rodríguez',
                'cell_number' => '3001234567',
                'course_id' => $course->id,
                'computer_id' => $computer->id,
            ],
        );
    }
}
