<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Layanan::updateOrCreate(
            ['nama_paket' => 'Cuci Reguler'],
            [
                'jenis' => 'Kiloan',
                'harga' => 7000,
                'estimasi' => '2 Hari',
                'deskripsi' => 'Layanan cuci dan setrika reguler.',
            ]
        );

        Layanan::updateOrCreate(
            ['nama_paket' => 'Cuci Express'],
            [
                'jenis' => 'Express',
                'harga' => 12000,
                'estimasi' => '1 Hari',
                'deskripsi' => 'Layanan cuci cepat.',
            ]
        );

        Layanan::updateOrCreate(
            ['nama_paket' => 'Cuci Satuan'],
            [
                'jenis' => 'Satuan',
                'harga' => 15000,
                'estimasi' => '2 Hari',
                'deskripsi' => 'Layanan pencucian pakaian per satuan.',
            ]
        );

        Layanan::updateOrCreate(
            ['nama_paket' => 'Cuci Premium'],
            [
                'jenis' => 'Kiloan',
                'harga' => 10000,
                'estimasi' => '3 Hari',
                'deskripsi' => 'Layanan pencucian premium.',
            ]
        );
    }
}