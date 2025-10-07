<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    public function index()
    {
        return response()->json(Jabatan::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), ['jabatan' => 'required|string|max:255']);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $jabatan = Jabatan::create($request->all());
        return response()->json($jabatan, 201);
    }

    public function show(Jabatan $jabatan)
    {
        return response()->json($jabatan);
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validator = Validator::make($request->all(), ['jabatan' => 'required|string|max:255']);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $jabatan->update($request->all());
        return response()->json($jabatan);
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return response()->json(['message' => 'Data Jabatan berhasil dihapus.'], 200);
    }
}