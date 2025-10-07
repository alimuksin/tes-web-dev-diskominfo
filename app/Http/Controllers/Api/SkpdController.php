<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skpd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SkpdController extends Controller
{
    public function index()
    {
        return response()->json(Skpd::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), ['skpd' => 'required|string|max:255']);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $skpd = Skpd::create($request->all());
        return response()->json($skpd, 201);
    }

    public function show(Skpd $skpd)
    {
        return response()->json($skpd);
    }

    public function update(Request $request, Skpd $skpd)
    {
        $validator = Validator::make($request->all(), ['skpd' => 'required|string|max:255']);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $skpd->update($request->all());
        return response()->json($skpd);
    }

    public function destroy(Skpd $skpd)
    {
        $skpd->delete();
        return response()->json(['message' => 'Data SKPD berhasil dihapus.'], 200);
    }
}