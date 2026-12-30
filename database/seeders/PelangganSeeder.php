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

        Pelanggan::create([
            'nama_pelanggan'=> 'Fargan Zukruf',
            'nomor_telepon' => '083171292729',
            'berat' => 10,
        ]);
        Pelanggan::create([
            'nama_pelanggan'=> 'Dimas Ardiansah',
            'nomor_telepon' => '081350708960',
            'berat' => 5,
        ]);
    }
}
