<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres=["Classic", "Pop", "Rap", "International", "House"];

        foreach($genres as $genre){
            DB::table('genres')->insert([
                'name'=> $genre,
                'created_at'=> Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
