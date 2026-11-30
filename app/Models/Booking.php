<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model untuk tabel bookings; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['booking_code', 'user_id', 'court_id', 'booking_date', 'start_time', 'end_time', 'duration', 'total_price', 'status', 'notes'])]
class Booking extends Model
{
    /**
     * Cast the booking date and calculated values.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'duration' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Pengguna yang membuat pemesanan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lapangan yang dipesan.
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    /**
     * Pembayaran yang tercatat untuk pemesanan ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Ulasan yang terkait dengan pemesanan ini.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
