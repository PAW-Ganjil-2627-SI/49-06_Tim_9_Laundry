<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = ['nama_pelanggan', 'nomor_telepon', 'berat', 'nama_bahan'];
    public function NamaBahan()
{
    return $this->belongsTo(NamaBahan::class);
}
}
