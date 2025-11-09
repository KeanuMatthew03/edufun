<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $writerIds = DB::table('writers')->pluck('id')->toArray();
        $categoryIds = DB::table('categories')->pluck('id')->toArray();

        for ($i = 0; $i < 6; $i++) {
            $title = $faker->sentence(6);

            DB::table('posts')->insert([
                'title' => $title,
                'slug' => Str::slug($title) . '-' . $i,
                'excerpt' => $faker->text(120),
                'content' => $faker->paragraphs(5, true),
                'post_date' => $faker->date(),
                'writer_id' => $faker->randomElement($writerIds),
                'category_id' => $faker->randomElement($categoryIds),
                'views' => $faker->numberBetween(10, 300),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
