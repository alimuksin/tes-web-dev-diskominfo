<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitKerjaController extends Controller
{
    public function index()
    {
        return response()->json(UnitKerja::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_kerja' => 'required|string|max:255',
            'skpd_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $unit_kerja = UnitKerja::create($request->all());
        return response()->json($unit_kerja, 201);
    }

    public function show(UnitKerja $unit_kerja)
    {
        return response()->json($unit_kerja);
    }

    public function update(Request $request, UnitKerja $unit_kerja)
    {
        $validator = Validator::make($request->all(), [
            'unit_kerja' => 'required|string|max:255',
            'skpd_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $unit_kerja->update($request->all());
        return response()->json($unit_kerja);
    }

    public function destroy(UnitKerja $unit_kerja)
    {
        $unit_kerja->delete();
        return response()->json(['message' => 'Data Unit Kerja berhasil dihapus.'], 200);
    }
}
