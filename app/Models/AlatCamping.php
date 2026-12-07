<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlatCamping extends Model
{
    protected $fillable = [
        'nama_alat',
        'kategori',
        'stok',
        'harga_sewa',
    ];

    public function detailPenyewaans(): HasMany
    {
        return $this->hasMany(DetailPenyewaan::class);
    }
}
