<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesertaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pesertas')->insert([
            [
                'nik' => '3201234567890001',
                'nama_peserta' => 'Budi Santoso',
                'alamat' => 'Bandung',
                'no_telp' => '081234567890',
                'email' => 'budi@gmail.com',
                'no_bpjs' => '12345678', // 🔥 tambah
                'kelas_bpjs' => '1',     // 🔥 tambah
                'status' => 1,           // 🔥 tambah
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '3201234567890002',
                'nama_peserta' => 'Siti Aisyah',
                'alamat' => 'Soreang',
                'no_telp' => '082345678901',
                'email' => 'siti@gmail.com',
                'no_bpjs' => '87654321', // 🔥 tambah (HARUS beda)
                'kelas_bpjs' => '2',     // 🔥 tambah
                'status' => 1,           // 🔥 tambah
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}