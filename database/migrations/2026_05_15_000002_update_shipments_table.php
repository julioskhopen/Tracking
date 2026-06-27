<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Add foreign key to users
            if (!Schema::hasColumn('shipments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            }
            
            // Add new columns if they don't exist
            if (!Schema::hasColumn('shipments', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('jenis_barang');
            }
            if (!Schema::hasColumn('shipments', 'harga_layanan')) {
                $table->decimal('harga_layanan', 10, 2)->nullable()->after('ongkir');
            }
            if (!Schema::hasColumn('shipments', 'harga_beli')) {
                $table->decimal('harga_beli', 10, 2)->nullable()->after('harga_layanan');
            }
            if (!Schema::hasColumn('shipments', 'status_tracking')) {
                $table->string('status_tracking')->default('pending')->after('status');
            }
            if (!Schema::hasColumn('shipments', 'tanggal_tiba')) {
                $table->date('tanggal_tiba')->nullable()->after('tanggal_kirim');
            }
            if (!Schema::hasColumn('shipments', 'catatan')) {
                $table->text('catatan')->nullable()->after('tanggal_tiba');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (Schema::hasColumn('shipments', 'user_id')) {
                $table->dropForeignKey(['user_id']);
                $table->dropColumn('user_id');
            }
            $table->dropColumnIfExists(['deskripsi', 'harga_layanan', 'harga_beli', 'status_tracking', 'tanggal_tiba', 'catatan']);
        });
    }
};
