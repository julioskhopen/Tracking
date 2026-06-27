<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'user_id',
        'kode_resi',
        'nama_barang',
        'jenis_barang',
        'deskripsi',
        'jumlah_barang',
        'berat_barang',
        'pengirim',
        'penerima',
        'alamat_tujuan',
        'ongkir',
        'harga_layanan',
        'harga_beli',
        'status',
        'status_tracking',
        'tanggal_kirim',
        'tanggal_tiba',
        'catatan'
    ];

    protected $casts = [
        'tanggal_kirim' => 'date',
        'tanggal_tiba' => 'date',
    ];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingHistories(): HasMany
    {
        return $this->hasMany(ShipmentTrackingHistory::class)->orderBy('waktu_perubahan', 'desc');
    }

    /**
     * Helper methods
     */
    public function calculateProfit()
    {
        return ($this->harga_layanan ?? 0) - ($this->harga_beli ?? 0);
    }

    public function updateStatus($status, $keterangan = null, $userId = null)
    {
        $this->status_tracking = $status;
        if ($status === 'tiba' && !$this->tanggal_tiba) {
            $this->tanggal_tiba = now()->toDateString();
        }
        $this->save();

        // Create tracking history
        ShipmentTrackingHistory::create([
            'shipment_id' => $this->id,
            'status' => $status,
            'keterangan' => $keterangan,
            'updated_by' => $userId,
        ]);
    }

    public function getLatestStatus()
    {
        return $this->trackingHistories()->first();
    }
}