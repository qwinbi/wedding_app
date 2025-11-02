<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'paket_vendor',
        'tanggal_event',
        'total_biaya',
        'bukti_transfer',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_event' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function getBuktiTransferUrlAttribute(): ?string
    {
        return $this->bukti_transfer ? asset('storage/bookings/' . $this->bukti_transfer) : null;
    }
}