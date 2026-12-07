<?php

namespace app\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaans = Penyewaan::with(['pelanggan', 'detailPenyewaans.alatCamping'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar penyewaan berhasil diambil',
            'data' => $penyewaans
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'status' => 'sometimes|in:menunggu,disewa,selesai,dibatalkan',
            'total_harga' => 'sometimes|numeric|min:0',
        ]);

        $penyewaan = Penyewaan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penyewaan berhasil ditambahkan',
            'data' => $penyewaan->load('pelanggan')
        ], 201);
    }

    public function show(string $id)
    {
        $penyewaan = Penyewaan::with([
            'pelanggan',
            'detailPenyewaans.alatCamping'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $penyewaan
        ]);
    }

    public function update(Request $request, string $id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        $validated = $request->validate([
            'pelanggan_id' => 'sometimes|required|exists:pelanggans,id',
            'tanggal_sewa' => 'sometimes|required|date',
            'tanggal_kembali' => 'sometimes|required|date|after_or_equal:tanggal_sewa',
            'status' => 'sometimes|required|in:menunggu,disewa,selesai,dibatalkan',
            'total_harga' => 'sometimes|required|numeric|min:0',
        ]);

        $penyewaan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penyewaan berhasil diperbarui',
            'data' => $penyewaan
        ]);
    }

    public function destroy(string $id)
    {
        $penyewaan = Penyewaan::findOrFail($id);
        $penyewaan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Penyewaan berhasil dihapus'
        ]);
    }
}
