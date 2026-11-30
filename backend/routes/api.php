<?php

use App\Http\Controllers\ApprenticeController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\ConsultasController;
use App\Http\Controllers\courseController;
use App\Http\Controllers\courseteacherController;
use App\Http\Controllers\teacherController;
use App\Http\Controllers\trainingcenterController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Todas las rutas se registran bajo el prefijo /api (ver bootstrap/app.php).
| Cada recurso expone los 5 métodos CRUD y, adicionalmente, los métodos GET
| de consulta con relaciones (estilo api.bloger.test).
|
*/

// Información general de la API
Route::get('/', function () {
    return response()->json([
        'message' => 'API AdminSena',
        'endpoints' => [
            'areas',
            'training-centers',
            'teachers',
            'courses',
            'course-teachers',
            'computers',
            'apprentices',
            'consultas',
            'upload-image',
        ],
    ]);
});

// Subida de imagen a Cloudinary (multipart/form-data, campo "imagen")
Route::post('/upload-image', [UploadController::class, 'upload']);

// CRUD completo (index, store, show, update, destroy) para cada tabla
Route::apiResource('areas', AreaController::class);
Route::apiResource('training-centers', trainingcenterController::class);
Route::apiResource('teachers', teacherController::class);
Route::apiResource('courses', courseController::class);
Route::apiResource('course-teachers', courseteacherController::class);
Route::apiResource('computers', ComputerController::class);
Route::apiResource('apprentices', ApprenticeController::class);

// Métodos GET adicionales (consultas con relaciones)
Route::prefix('consultas')->group(function () {
    Route::get('areas-con-cursos', [ConsultasController::class, 'areasConCursos'])
        ->name('api.v1.consultas.areas-con-cursos');
    Route::get('cursos-con-profesores', [ConsultasController::class, 'cursosConProfesores'])
        ->name('api.v1.consultas.cursos-con-profesores');
    Route::get('aprendices-por-curso', [ConsultasController::class, 'aprendicesPorCurso'])
        ->name('api.v1.consultas.aprendices-por-curso');
    Route::get('profesores-por-area', [ConsultasController::class, 'profesoresPorArea'])
        ->name('api.v1.consultas.profesores-por-area');
    Route::get('computadoras-con-aprendices', [ConsultasController::class, 'computadorasConAprendices'])
        ->name('api.v1.consultas.computadoras-con-aprendices');
});
