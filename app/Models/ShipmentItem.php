<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    protected $fillable = [
        'shipment_id',
        'nama_item',
        'deskripsi',
        'kategori',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'berat',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /**
     * Mutators
     */
    public function setTotalHargaAttribute($value)
    {
        // Auto calculate if harga_satuan and jumlah are present
        if ($this->harga_satuan) {
            $this->attributes['total_harga'] = $this->harga_satuan * $this->jumlah;
        } else {
            $this->attributes['total_harga'] = $value;
        }
    }
}
