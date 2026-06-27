<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentTrackingHistory extends Model
{
    protected $table = 'shipment_tracking_histories';

    protected $fillable = [
        'shipment_id',
        'status',
        'keterangan',
        'waktu_perubahan',
        'updated_by',
    ];

    protected $casts = [
        'waktu_perubahan' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Status labels for display
     */
    public static function getStatusLabels()
    {
        return [
            'pending' => 'Pending',
            'di_gudang' => 'Di Gudang',
            'di_truk' => 'Di Truk Pengangkut',
            'dalam_perjalanan' => 'Dalam Perjalanan',
            'tiba' => 'Tiba di Tujuan',
            'selesai' => 'Selesai',
        ];
    }

    public function getStatusLabel()
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }
}
