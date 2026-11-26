<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class courseController extends Controller
{
    /** GET /api/courses */
    public function index()
    {
        return response()->json(Course::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/courses */
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_number' => 'required|string|max:255',
            'day' => 'required|string|max:255',
            'area_id' => 'required|exists:areas,id',
            'training_center_id' => 'required|exists:training_centers,id',
        ]);

        $course = Course::create($data);

        return response()->json([
            'message' => 'Curso creado correctamente',
            'data' => $course,
        ], 201);
    }

    /** GET /api/courses/{id} */
    public function show($id)
    {
        return response()->json(Course::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/courses/{id} */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'course_number' => 'sometimes|required|string|max:255',
            'day' => 'sometimes|required|string|max:255',
            'area_id' => 'sometimes|required|exists:areas,id',
            'training_center_id' => 'sometimes|required|exists:training_centers,id',
        ]);

        $course = Course::findOrFail($id);
        $course->update($data);

        return response()->json($course, 200);
    }

    /** DELETE /api/courses/{id} */
    public function destroy($id)
    {
        Course::findOrFail($id)->delete();

        return response()->json(['message' => 'Curso eliminado correctamente'], 200);
    }
}
