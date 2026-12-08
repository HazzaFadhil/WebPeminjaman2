<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create('id_ID');
        for($i = 1; $i <= 50; $i++){
            DB::table('pegawai')->insert([
                'pegawai_nama' => $faker->name(),
                'pegawai_jabatan' => $faker->jobTitle(),
                'pegawai_umur' => $faker->numberBetween(20, 60),
                'pegawai_alamat' => $faker->address()
            ]);
        }
        //insert data ke table pegawai
        DB::table('pegawai')->insert([
            'pegawai_nama' => 'John ',
            'pegawai_jabatan' => 'Manager',
            'pegawai_umur' => 17,
            'pegawai_alamat' => 'CKM, jawabarat'
        ]);
    }
}
