<?php

namespace Database\Seeders;
use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // data faker indonesia
       $faker = fake('id_ID');

        for ($i = 1; $i <= 20; $i++) {
            DB::table('pegawai')->insert([
                'pegawai_nama' => $faker->name(),
                'pegawai_jabatan' => 'Karyawan',
                'pegawai_umur' => $faker->numberBetween(22, 45),
                'pegawai_alamat' => $faker->address(),
            ]);
        }
    }
}