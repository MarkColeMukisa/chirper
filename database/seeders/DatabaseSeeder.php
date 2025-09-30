<?php

namespace Database\Seeders;

use App\Models\Chirp;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Chirp::factory()->create([
            'message' => 'My first chirp in the db'
        ]);
    }
}
