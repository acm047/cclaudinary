<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use Illuminate\Http\Request;

class ComputerController extends Controller
{
    /** GET /api/computers */
    public function index()
    {
        return response()->json(Computer::included()->filter()->sort()->getOrPaginate(), 200);
    }

    /** POST /api/computers */
    public function store(Request $request)
    {
        $data = $request->validate([
            'number' => 'required|string|max:255|unique:computers,number',
            'brand' => 'required|string|max:255',
        ]);

        $computer = Computer::create($data);

        return response()->json([
            'message' => 'Computadora creada correctamente',
            'data' => $computer,
        ], 201);
    }

    /** GET /api/computers/{id} */
    public function show($id)
    {
        return response()->json(Computer::included()->findOrFail($id), 200);
    }

    /** PUT|PATCH /api/computers/{id} */
    public function update(Request $request, $id)
    {
        $computer = Computer::findOrFail($id);

        $data = $request->validate([
            'number' => 'sometimes|required|string|max:255|unique:computers,number,'.$computer->id,
            'brand' => 'sometimes|required|string|max:255',
        ]);

        $computer->update($data);

        return response()->json($computer, 200);
    }

    /** DELETE /api/computers/{id} */
    public function destroy($id)
    {
        Computer::findOrFail($id)->delete();

        return response()->json(['message' => 'Computadora eliminada correctamente'], 200);
    }
}
