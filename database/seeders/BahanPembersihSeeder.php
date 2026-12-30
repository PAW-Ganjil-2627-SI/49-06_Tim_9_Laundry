<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanPembersihSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bahan_pembersih')->insert([
            [
                'nama_bahan' => 'Deterjen Cair',
                'kategori' => 'Deterjen',
                'merek' => 'Attack',
                'stok' => 20,
                'satuan' => 'Liter',
                'nama_supplier' => 'PT Wings',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Pewangi Laundry',
                'kategori' => 'Pewangi',
                'merek' => 'Molto',
                'stok' => 15,
                'satuan' => 'Liter',
                'nama_supplier' => 'PT Unilever',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Pemutih Pakaian',
                'kategori' => 'Pemutih',
                'merek' => 'Bayclin',
                'stok' => 10,
                'satuan' => 'Botol',
                'nama_supplier' => 'PT Johnson',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}