<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{

    public function index()
    {
        $pegawai = Pegawai::with(['jabatan', 'skpd', 'unitKerja'])->get();
        return response()->json($pegawai);

    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|unique:pegawai|max:255',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatan,id',
            'skpd_id' => 'required|exists:skpd,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'nama_golongan' => 'nullable|string|max:255',
            'nama_pangkat' => 'nullable|string|max:255',
            'alamat_lengkap' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pegawai = Pegawai::create($request->all());
        return response()->json($pegawai, 201);
    }

    /**
     * Display the specified resource.
     * Menampilkan detail data pegawai dengan relasi terkait.
     */
    public function show(Pegawai $pegawai)
    {
        // Menggunakan load() untuk memuat relasi pada model yang sudah ada
        $pegawai->load(['jabatan', 'skpd', 'unitKerja']);
        return response()->json($pegawai);
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data pegawai.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|unique:pegawai,nip,' . $pegawai->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatan,id',
            'skpd_id' => 'required|exists:skpd,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'nama_golongan' => 'nullable|string|max:255',
            'nama_pangkat' => 'nullable|string|max:255',
            'alamat_lengkap' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pegawai->update($request->all());
        return response()->json($pegawai);
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data pegawai.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return response()->json(['message' => 'Data Pegawai berhasil dihapus.'], 200);
    }
}