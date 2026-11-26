<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /** GET /api/areas — admite ?included=, ?filter[name]=, ?sort=, ?perPage= */
    public function index()
    {
        return response()->json(Area::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/areas */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $area = Area::create($data);

        return response()->json([
            'message' => 'Área creada correctamente',
            'data' => $area,
        ], 201);
    }

    /** GET /api/areas/{id} */
    public function show($id)
    {
        return response()->json(Area::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/areas/{id} */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $area = Area::findOrFail($id);
        $area->update($data);

        return response()->json($area, 200);
    }

    /** DELETE /api/areas/{id} */
    public function destroy($id)
    {
        Area::findOrFail($id)->delete();

        return response()->json(['message' => 'Área eliminada correctamente'], 200);
    }
}
