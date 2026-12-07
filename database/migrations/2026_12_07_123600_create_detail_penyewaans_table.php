
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penyewaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewaan_id')
                  ->constrained('penyewaans')
                  ->cascadeOnDelete();
            $table->foreignId('alat_camping_id')
                  ->constrained('alat_campings')
                  ->cascadeOnDelete();
            $table->integer('jumlah');
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penyewaans');
    }
};
