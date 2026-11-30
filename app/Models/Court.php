<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Model untuk tabel courts; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['name', 'description', 'image', 'price_per_hour', 'status'])]
class Court extends Model
{
    /**
     * Cast hourly rates as fixed-precision decimals.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_hour' => 'decimal:2',
        ];
    }

    /**
     * Jam operasional yang dimiliki lapangan ini.
     */
    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class);
    }

    /**
     * Semua pemesanan untuk lapangan ini.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Ulasan lapangan yang diambil melalui pemesanan terkait.
     */
    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Booking::class, 'court_id', 'booking_id');
    }
}
