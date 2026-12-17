<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PenggunaTeleponSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        for ($i = 1; $i <= 9; $i++) {
            $rawNama = $faker->name();
            $nama = is_array($rawNama) ? implode(' ', Arr::flatten($rawNama)) : (string) $rawNama;

            $penggunaId = DB::table('pengguna')->insertGetId([
                'nama' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $rawPhone = $faker->phoneNumber();
            $phone = is_array($rawPhone) ? implode(' ', Arr::flatten($rawPhone)) : (string) $rawPhone;

            DB::table('telepon')->insert([
                'nomor_telepon' => substr($phone, 0, 20),
                'pengguna_id' => $penggunaId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
