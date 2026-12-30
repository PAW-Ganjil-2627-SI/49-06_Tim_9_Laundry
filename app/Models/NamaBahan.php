<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamaBahan extends Model{
    protected $fillable = ['nama_bahan'];
    public function Pelanggan()
{
    return $this->hasMany(Pelanggan::class);
}
}

