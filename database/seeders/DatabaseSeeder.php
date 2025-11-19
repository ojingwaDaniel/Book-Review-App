<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        $groups = [
            [33, "good"],
            [34, "average"],
            [33, "bad"]
        ];
        foreach ($groups as [$count, $state]) {
            Book::factory($count)->create()->each(function ($book) use($state){
                $numReviews = random_int(5, 30);
                Review::factory()->count($numReviews)->{$state}()->for($book)->create();

            });
        }
    }



}
