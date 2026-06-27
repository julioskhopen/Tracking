<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_profits', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->unsignedTinyInteger('bulan'); // 1-12
            $table->decimal('total_pendapatan', 12, 2)->default(0); // total harga_layanan
            $table->decimal('total_biaya', 12, 2)->default(0); // total harga_beli
            $table->decimal('total_keuntungan', 12, 2)->default(0); // pendapatan - biaya
            $table->integer('jumlah_pengiriman')->default(0);
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_profits');
    }
};
