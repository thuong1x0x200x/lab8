<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = ['Hành động', 'Võ thuật', 'Tình cảm', 'Kinh dị', 'Hoạt hình'];

        foreach ($genres as $name) {
            Genre::create(['name' => $name]);
        }
    }

}
