<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk tabel settings; nama tabel dikenali otomatis dari nama kelas.
 */
#[Fillable(['setting_key', 'setting_value'])]
class Setting extends Model {}
