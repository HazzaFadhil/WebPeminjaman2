<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ArticleTagSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake();

        for ($i = 1; $i <= 10; $i++) {
            $rawJudul = $faker->sentence(6);
            $judul = is_array($rawJudul) ? implode(' ', Arr::flatten($rawJudul)) : (string) $rawJudul;

            $articleId = DB::table('articles')->insertGetId([
                'judul' => $judul,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $jumlahTag = rand(2, 5);
            for ($j = 1; $j <= $jumlahTag; $j++) {
                $rawTag = $faker->word();
                $tag = is_array($rawTag) ? implode(' ', Arr::flatten($rawTag)) : (string) $rawTag;

                DB::table('tags')->insert([
                    'tag' => $tag,
                    'article_id' => $articleId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
