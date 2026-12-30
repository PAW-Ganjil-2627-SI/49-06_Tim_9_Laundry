<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanPembersih extends Model
{
    use HasFactory;

    protected $table = 'bahan_pembersih';

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'merek',
        'stok',
        'satuan',
        'nama_supplier',
        'mesin_id',
    ];

    public function mesin(): BelongsTo
    {
        return $this->belongsTo(Mesin::class, 'mesin_id');
    }
}