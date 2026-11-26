<?php

namespace App\Http\Controllers;

use App\Models\Training_center;
use Illuminate\Http\Request;

class trainingcenterController extends Controller
{
    /** GET /api/training-centers */
    public function index()
    {
        return response()->json(Training_center::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/training-centers */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        $center = Training_center::create($data);

        return response()->json([
            'message' => 'Centro de formación creado correctamente',
            'data' => $center,
        ], 201);
    }

    /** GET /api/training-centers/{id} */
    public function show($id)
    {
        return response()->json(Training_center::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/training-centers/{id} */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'location' => 'sometimes|required|string|max:255',
        ]);

        $center = Training_center::findOrFail($id);
        $center->update($data);

        return response()->json($center, 200);
    }

    /** DELETE /api/training-centers/{id} */
    public function destroy($id)
    {
        Training_center::findOrFail($id)->delete();

        return response()->json(['message' => 'Centro de formación eliminado correctamente'], 200);
    }
}
