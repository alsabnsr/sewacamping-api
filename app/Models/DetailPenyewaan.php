<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenyewaan extends Model
{
    protected $fillable = [
        'penyewaan_id',
        'alat_camping_id',
        'jumlah',
        'harga_sewa',
        'subtotal',
    ];

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class);
    }

    public function alatCamping(): BelongsTo
    {
        return $this->belongsTo(AlatCamping::class);
    }
}
