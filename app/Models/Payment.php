<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model untuk tabel payments; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['booking_id', 'payment_method_id', 'amount', 'payment_status', 'proof_image', 'transaction_reference', 'payment_date', 'notes'])]
class Payment extends Model
{
    /**
     * Cast stored payment amounts and dates.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    /**
     * Pemesanan yang dibayar.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Metode yang digunakan untuk pembayaran ini.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
