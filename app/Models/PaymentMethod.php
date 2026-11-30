<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model untuk tabel payment_methods; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['name', 'type', 'account_number', 'account_name', 'provider', 'status'])]
class PaymentMethod extends Model
{
    /**
     * Pembayaran yang menggunakan metode ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
