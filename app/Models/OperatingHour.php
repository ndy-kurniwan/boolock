<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model untuk tabel operating_hours; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['court_id', 'day_of_week', 'open_time', 'close_time', 'is_closed'])]
class OperatingHour extends Model
{
    /**
     * Cast the schedule day and closure flag to their intended types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    /**
     * Lapangan yang memiliki jam operasional ini.
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}
