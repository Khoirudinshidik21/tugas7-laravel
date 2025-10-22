<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('genres')->insert([
            ['id' => 1, 'name' => 'Action', 'description' => 'Genre yang menekankan pada adegan aksi, pertempuran, dan kecepatan.'],
            ['id' => 2, 'name' => 'Fantasy', 'description' => 'Genre fantasi berlatar dunia khayalan dan sihir.'],
            ['id' => 3, 'name' => 'Drama', 'description' => 'Genre yang fokus pada emosi dan konflik karakter.'],
            ['id' => 4, 'name' => 'Self Development', 'description' => 'Genre untuk pengembangan diri.'],
        ]);
    }
}
