<?php

namespace Database\Seeders;

use App\Models\Mesin;
use Illuminate\Database\Seeder;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode' => 'MSN-01',
                'jenis' => 'Mesin Cuci Front Load',
                'merek' => 'LG',
                'kapasitas' => 10,
                'status' => 'tersedia',
            ],
            [
                'kode' => 'MSN-02',
                'jenis' => 'Mesin Pengering',
                'merek' => 'Samsung',
                'kapasitas' => 8,
                'status' => 'tersedia',
            ],
            [
                'kode' => 'MSN-03',
                'jenis' => 'Mesin Cuci & Pengering',
                'merek' => 'Electrolux',
                'kapasitas' => 12,
                'status' => 'digunakan',
            ],
        ];

        foreach ($items as $item) {
            Mesin::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}