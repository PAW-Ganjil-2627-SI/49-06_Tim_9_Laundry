<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    use HasFactory;

    protected $table = 'mesin';
    protected $fillable = ['kode', 'jenis', 'merek', 'kapasitas', 'status', 'deterjen_id'];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}