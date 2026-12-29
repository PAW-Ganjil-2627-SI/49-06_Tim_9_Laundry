<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            'nama_pelanggan'=> 'Fariq Zahran',
            'nomor_telepon' => '081224722640',
            'berat' => 5,
        ]);
    }
}
