<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Obat::insert([
            [
                'nama_obat' => 'Paracetamol 500mg',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_obat' => 'Promag',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-08-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_obat' => 'Hansaplast',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => '2028-05-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}