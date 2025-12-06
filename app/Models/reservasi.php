<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasis';

    protected $fillable = [
        'kamar_id',
        'nama',
        'email',
        'telepon',
        'check_in',
        'check_out',
        'catatan',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}

