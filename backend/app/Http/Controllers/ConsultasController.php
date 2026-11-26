<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Computer;
use App\Models\Course;

/**
 * Métodos GET adicionales con relaciones (equivalentes a consulta1/consulta2
 * del proyecto api.bloger.test).
 */
class ConsultasController extends Controller
{
    /** GET /api/consultas/areas-con-cursos */
    public function areasConCursos()
    {
        return response()->json(
            Area::with(['courses', 'courses.teachers', 'courses.apprentices'])->get(),
            200
        );
    }

    /** GET /api/consultas/cursos-con-profesores */
    public function cursosConProfesores()
    {
        return response()->json(
            Course::with(['teachers', 'area', 'trainingCenter'])->get(),
            200
        );
    }

    /** GET /api/consultas/aprendices-por-curso */
    public function aprendicesPorCurso()
    {
        return response()->json(
            Course::with(['apprentices', 'apprentices.computer'])->get(),
            200
        );
    }

    /** GET /api/consultas/profesores-por-area */
    public function profesoresPorArea()
    {
        return response()->json(
            Area::with(['teachers', 'teachers.courses'])->get(),
            200
        );
    }

    /** GET /api/consultas/computadoras-con-aprendices */
    public function computadorasConAprendices()
    {
        return response()->json(
            Computer::with(['apprentices', 'apprentices.course'])->get(),
            200
        );
    }
}
