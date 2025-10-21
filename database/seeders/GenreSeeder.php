<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::create([
            'name' => 'Action',
            'description' => 'Genre yang menekankan pada adegan aksi, pertempuran, dan kecepatan.'
        ]);
        Genre::create([
            'name' => 'Drama',
            'description' => 'Genre yang fokus pada emosi dan konflik karakter.'
        ]);
    }
}
