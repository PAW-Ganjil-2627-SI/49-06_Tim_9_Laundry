<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama_paket',
        'jenis',
        'harga',
        'estimasi',
        'deskripsi',
        'mesin_id'
    ];
    public function mesin() {
        return $this->belongsTo(Mesin::class);
    }
}