<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;
protected $table = 'pasien';
    protected $fillable = [
        'nama', 'alamat', 'no_telpon', 'rumah_sakit_id'
    ];

    // Relasi: Pasien milik 1 rumah sakit
    public function rumahSakit()
    {
        return $this->belongsTo(RumahSakit::class, 'rumah_sakit_id');
    }
}
