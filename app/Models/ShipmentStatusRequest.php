<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentStatusRequest extends Model
{
    protected $table = 'shipment_status_requests';

    protected $fillable = [
        'shipment_id',
        'requested_status',
        'keterangan',
        'requested_by',
        'status',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
