<?php

namespace app\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailPenyewaan;
use App\Models\Penyewaan;
use App\Models\AlatCamping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenyewaanController extends Controller
{
    public function index()
    {
        $details = DetailPenyewaan::with([
            'penyewaan.pelanggan',
            'alatCamping'
        ])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar detail penyewaan berhasil diambil',
            'data' => $details
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'alat_camping_id' => 'required|exists:alat_campings,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {
            $alat = AlatCamping::whereKey($validated['alat_camping_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($alat->stok < $validated['jumlah']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok alat camping tidak mencukupi'
                ], 422);
            }

            $hargaSewa = $alat->harga_sewa;
            $subtotal = $hargaSewa * $validated['jumlah'];

            $detail = DetailPenyewaan::create([
                'penyewaan_id' => $validated['penyewaan_id'],
                'alat_camping_id' => $validated['alat_camping_id'],
                'jumlah' => $validated['jumlah'],
                'harga_sewa' => $hargaSewa,
                'subtotal' => $subtotal,
            ]);

            $alat->decrement('stok', $validated['jumlah']);

            $penyewaan = Penyewaan::findOrFail($validated['penyewaan_id']);
            $penyewaan->increment('total_harga', $subtotal);

            return response()->json([
                'success' => true,
                'message' => 'Detail penyewaan berhasil ditambahkan',
                'data' => $detail->load('alatCamping')
            ], 201);
        });
    }

    public function show(string $id)
    {
        $detail = DetailPenyewaan::with([
            'penyewaan.pelanggan',
            'alatCamping'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $detail
        ]);
    }

    public function update(Request $request, string $id)
    {
        $detail = DetailPenyewaan::findOrFail($id);

        $validated = $request->validate([
            'jumlah' => 'sometimes|required|integer|min:1',
        ]);

        if (isset($validated['jumlah'])) {
            return response()->json([
                'success' => false,
                'message' => 'Perubahan jumlah belum didukung. Hapus detail dan tambahkan kembali.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $detail
        ]);
    }

    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {
            $detail = DetailPenyewaan::findOrFail($id);

            $alat = AlatCamping::whereKey($detail->alat_camping_id)
                ->lockForUpdate()
                ->firstOrFail();

            $alat->increment('stok', $detail->jumlah);

            $penyewaan = Penyewaan::findOrFail($detail->penyewaan_id);
            $penyewaan->decrement('total_harga', $detail->subtotal);

            $detail->delete();

            return response()->json([
                'success' => true,
                'message' => 'Detail penyewaan berhasil dihapus'
            ]);
        });
    }
}
