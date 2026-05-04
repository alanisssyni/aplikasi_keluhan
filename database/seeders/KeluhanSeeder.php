<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeluhanSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now()->format('Y-m-d');

        DB::table('keluhans')->insert([
            [
                'id_peserta' => 1,
                'id_admin' => null,
                'tanggal_keluhan' => $now,
                'jenis_keluhan' => 'Jaringan',
                'deskripsi_keluhan' => 'Internet di ruang lab sering lambat.',
                'status_keluhan' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_peserta' => 2,
                'id_admin' => null,
                'tanggal_keluhan' => $now,
                'jenis_keluhan' => 'Aplikasi',
                'deskripsi_keluhan' => 'Aplikasi sering error saat login.',
                'status_keluhan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_peserta' => 1,
                'id_admin' => null,
                'tanggal_keluhan' => $now,
                'jenis_keluhan' => 'Layanan',
                'deskripsi_keluhan' => 'Respon admin terlalu lama.',
                'status_keluhan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}