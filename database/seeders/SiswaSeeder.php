<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::insert([
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Aisyah',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '082345678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Muhammad Rizky',
                'kelas' => 'X TJKT 1',
                'jurusan' => 'TJKT',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '085212345678',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}