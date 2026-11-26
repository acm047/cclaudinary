<?php

namespace App\Http\Controllers;

use App\Models\Apprentice;
use Illuminate\Http\Request;

class ApprenticeController extends Controller
{
    /** GET /api/apprentices */
    public function index()
    {
        return response()->json(Apprentice::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/apprentices */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:apprentices,email',
            'cell_number' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'computer_id' => 'nullable|exists:computers,id',
        ]);

        $apprentice = Apprentice::create($data);

        return response()->json([
            'message' => 'Aprendiz creado correctamente',
            'data' => $apprentice,
        ], 201);
    }

    /** GET /api/apprentices/{id} */
    public function show($id)
    {
        return response()->json(Apprentice::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/apprentices/{id} */
    public function update(Request $request, $id)
    {
        $apprentice = Apprentice::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:apprentices,email,'.$apprentice->id,
            'cell_number' => 'sometimes|required|string|max:255',
            'course_id' => 'sometimes|required|exists:courses,id',
            'computer_id' => 'nullable|exists:computers,id',
        ]);

        $apprentice->update($data);

        return response()->json($apprentice, 200);
    }

    /** DELETE /api/apprentices/{id} */
    public function destroy($id)
    {
        Apprentice::findOrFail($id)->delete();

        return response()->json(['message' => 'Aprendiz eliminado correctamente'], 200);
    }
}
