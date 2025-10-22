<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GenreSeeder::class,
            AuthorSeeder::class,
            \Database\Seeders\BookSeeder::class, // <--- bisa full path sebagai solusi cache
            UserSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
