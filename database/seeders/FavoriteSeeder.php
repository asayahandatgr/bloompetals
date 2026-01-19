<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Flower;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Favorite::create([
            'user_id' => User::first()->id,
            'flower_id' => Flower::first()->id,
        ]);
    }
}
