<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('categories')->insert([
            ['name' => 'Data Science', 'slug' => Str::slug('Data Science')],
            ['name' => 'Network Security', 'slug' => Str::slug('Network Security')],
            ['name' => 'Interactive Multimedia', 'slug' => Str::slug('Interactive Multimedia')],
            ['name' => 'Software Engineering', 'slug' => Str::slug('Software Engineering')],
        ]);
    }
}
