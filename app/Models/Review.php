<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model untuk tabel reviews; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['user_id', 'booking_id', 'rating', 'comment'])]
class Review extends Model
{
    /**
     * Cast ratings as integers.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    /**
     * Pengguna yang menulis ulasan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pemesanan yang menjadi dasar ulasan ini.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
