<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([[
            'id' => 1,
            'title' => 'Le Petit Prince',
            'pages' => 96,
            'quantity' => 10,
        ],
        [
            'id' => 2,
            'title' => 'Tralala',
            'pages' => 66,
            'quantity' => 9,
        ]]);
    }
}
