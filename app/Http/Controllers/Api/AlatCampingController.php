<?php

namespace app\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlatCamping;
use Illuminate\Http\Request;

class AlatCampingController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar alat camping berhasil diambil',
            'data' => AlatCamping::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'harga_sewa' => 'required|numeric|min:0',
        ]);

        $alat = AlatCamping::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Alat camping berhasil ditambahkan',
            'data' => $alat
        ], 201);
    }

    public function show(string $id)
    {
        $alat = AlatCamping::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $alat
        ]);
    }

    public function update(Request $request, string $id)
    {
        $alat = AlatCamping::findOrFail($id);

        $validated = $request->validate([
            'nama_alat' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:100',
            'stok' => 'sometimes|required|integer|min:0',
            'harga_sewa' => 'sometimes|required|numeric|min:0',
        ]);

        $alat->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Alat camping berhasil diperbarui',
            'data' => $alat
        ]);
    }

    public function destroy(string $id)
    {
        $alat = AlatCamping::findOrFail($id);
        $alat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Alat camping berhasil dihapus'
        ]);
    }
}
