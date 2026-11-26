<?php

namespace App\Http\Controllers;

use App\Models\Course_teacher;
use Illuminate\Http\Request;

class courseteacherController extends Controller
{
    /** GET /api/course-teachers */
    public function index()
    {
        return response()->json(Course_teacher::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/course-teachers */
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $relation = Course_teacher::firstOrCreate($data);

        return response()->json([
            'message' => 'Relación curso-profesor creada correctamente',
            'data' => $relation,
        ], 201);
    }

    /** GET /api/course-teachers/{id} */
    public function show($id)
    {
        return response()->json(Course_teacher::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/course-teachers/{id} */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'course_id' => 'sometimes|required|exists:courses,id',
            'teacher_id' => 'sometimes|required|exists:teachers,id',
        ]);

        $relation = Course_teacher::findOrFail($id);
        $relation->update($data);

        return response()->json($relation, 200);
    }

    /** DELETE /api/course-teachers/{id} */
    public function destroy($id)
    {
        Course_teacher::findOrFail($id)->delete();

        return response()->json(['message' => 'Relación eliminada correctamente'], 200);
    }
}
