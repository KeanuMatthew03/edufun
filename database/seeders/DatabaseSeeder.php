<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Writer;
use App\Models\Post;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat kategori sesuai NIM ganjil (Data Science & Network Security)
        $dataScience = Category::firstOrCreate([
            'slug' => 'data-science'
        ], [
            'name' => 'Data Science'
        ]);

        $networkSecurity = Category::firstOrCreate([
            'slug' => 'network-security'
        ], [
            'name' => 'Network Security'
        ]);

        // Buat writer contoh
        $writers = Writer::factory()->count(3)->create();

        // Faker untuk isi konten dummy
        $faker = \Faker\Factory::create();

        // Buat 6 artikel Data Science
        foreach (range(1, 6) as $i) {
            Post::create([
                'title' => "Data Science - Materi {$i}",
                'slug' => 'data-science-materi-'.$i.'-'.Str::random(5),
                'excerpt' => $faker->sentence(12),
                'content' => $faker->paragraphs(6, true),
                'post_date' => now()->subDays(rand(0, 30))->format('Y-m-d'),
                'category_id' => $dataScience->id,
                'writer_id' => $writers->random()->id,
            ]);
        }

        // Buat 4 artikel Network Security
        foreach (range(1, 4) as $i) {
            Post::create([
                'title' => "Network Security - Materi {$i}",
                'slug' => 'network-security-materi-'.$i.'-'.Str::random(5),
                'excerpt' => $faker->sentence(12),
                'content' => $faker->paragraphs(6, true),
                'post_date' => now()->subDays(rand(0, 60))->format('Y-m-d'),
                'category_id' => $networkSecurity->id,
                'writer_id' => $writers->random()->id,
            ]);
        }
    }
}
