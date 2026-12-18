<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnggotaHadiahSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('anggota')->insert([
            ['id' => 1, 'nama' => 'Sari Tania Puspita', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'Diki Alfarabi Hadi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama' => 'Luluh Sinaga', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama' => 'Lamar Putra', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama' => 'Banawi Kuswoyo', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'nama' => 'Ratih Wijayanti', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('hadiah')->insert([
            ['id' => 1, 'nama_hadiah' => 'Kulkas', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama_hadiah' => 'Lemari', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama_hadiah' => 'Rumah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama_hadiah' => 'Mobil', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama_hadiah' => 'Sepeda Motor', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'nama_hadiah' => 'Pulpen', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'nama_hadiah' => 'Tas', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'nama_hadiah' => 'Sepatu', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'nama_hadiah' => 'Voucher', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'nama_hadiah' => 'Mouse', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'nama_hadiah' => 'Laptop', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('anggota_hadiah')->insert([
            ['anggota_id' => 6, 'hadiah_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 2, 'hadiah_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 6, 'hadiah_id' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 3, 'hadiah_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 3, 'hadiah_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 1, 'hadiah_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 4, 'hadiah_id' => 11, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 5, 'hadiah_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 2, 'hadiah_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 6, 'hadiah_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 3, 'hadiah_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 2, 'hadiah_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 1, 'hadiah_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 6, 'hadiah_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['anggota_id' => 3, 'hadiah_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
