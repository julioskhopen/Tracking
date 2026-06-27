<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('nama_item');
            $table->text('deskripsi')->nullable();
            $table->string('kategori'); // spare part, alat bangunan, dll
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 10, 2)->nullable();
            $table->decimal('total_harga', 10, 2)->nullable();
            $table->double('berat'); // dalam kg
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
