<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        for ($i = 1; $i <= 20; $i++) {
            Siswa::create([
                'nama' => $faker->name(),
                'nis' => 123455 + $i,
                'alamat' => $faker->address(),
            ]);
        }
    }
}
