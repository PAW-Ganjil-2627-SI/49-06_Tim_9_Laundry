<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesin extends Model
{
    use HasFactory;

    protected $table = 'mesin';

    protected $fillable = [
        'kode',
        'jenis',
        'merek',
        'kapasitas',
        'status'
    ];

    public function bahanPembersih(): HasMany
    {
        return $this->hasMany(
            BahanPembersih::class,
            'mesin_id'
        );
    }
}