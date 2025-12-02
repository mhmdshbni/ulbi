<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruangan;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        Ruangan::create([
            'kode_ruangan' => 'R-01',
            'nama_ruangan' => 'Ruang 1',
            'status' => 'AVAILABLE',
            'gambar' => 'ruang1.jpg'
        ]);

        Ruangan::create([
            'kode_ruangan' => 'R-02',
            'nama_ruangan' => 'Ruang 2',
            'status' => 'AVAILABLE',
            'gambar' => 'ruang2.jpg'
        ]);

        Ruangan::create([
            'kode_ruangan' => 'R-03',
            'nama_ruangan' => 'Ruang 3',
            'status' => 'AVAILABLE',
            'gambar' => 'ruang3.jpg'
        ]);
    }
}
