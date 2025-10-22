<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'author_id' => 1,
                'genre_id' => 1,
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'description' => 'An orphaned boy enrolls in a school of wizardry...',
                'price' => 50000,
                'stock' => 50,
                'cover_photo' => 'harry_potter.jpg'
            ],
            [
                'author_id' => 2,
                'genre_id' => 2,
                'title' => 'The Hobbit',
                'description' => 'A hobbit embarks on a journey with a group of dwarves...',
                'price' => 45000,
                'stock' => 40,
                'cover_photo' => 'hobbit.jpg'
            ],
            [
                'author_id' => 3,
                'genre_id' => 1,
                'title' => 'Percy Jackson & The Olympians',
                'description' => 'A boy discovers he is a demigod and goes on adventures...',
                'price' => 40000,
                'stock' => 35,
                'cover_photo' => 'percy_jackson.jpg'
            ],
            [
                'author_id' => 4,
                'genre_id' => 3,
                'title' => 'To Kill a Mockingbird',
                'description' => 'A story of racial injustice in the American South...',
                'price' => 48000,
                'stock' => 30,
                'cover_photo' => 'mockingbird.jpg'
            ],
            [
                'author_id' => 5,
                'genre_id' => 4,
                'title' => 'Atomic Habits',
                'description' => 'A guide to building good habits and breaking bad ones...',
                'price' => 55000,
                'stock' => 20,
                'cover_photo' => 'atomic_habits.jpg'
            ]
        ]);
    }
}
