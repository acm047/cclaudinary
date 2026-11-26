<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class teacherController extends Controller
{
    /** GET /api/teachers */
    public function index()
    {
        return response()->json(Teacher::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/teachers */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:teachers,email',
            'area_id' => 'required|exists:areas,id',
            'training_center_id' => 'required|exists:training_centers,id',
        ]);

        $teacher = Teacher::create($data);

        return response()->json([
            'message' => 'Profesor creado correctamente',
            'data' => $teacher,
        ], 201);
    }

    /** GET /api/teachers/{id} */
    public function show($id)
    {
        return response()->json(Teacher::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/teachers/{id} */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:teachers,email,'.$teacher->id,
            'area_id' => 'sometimes|required|exists:areas,id',
            'training_center_id' => 'sometimes|required|exists:training_centers,id',
        ]);

        $teacher->update($data);

        return response()->json($teacher, 200);
    }

    /** DELETE /api/teachers/{id} */
    public function destroy($id)
    {
        Teacher::findOrFail($id)->delete();

        return response()->json(['message' => 'Profesor eliminado correctamente'], 200);
    }
}
