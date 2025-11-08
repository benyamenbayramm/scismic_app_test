<?php

namespace Database\Seeders;

use App\Models\Posting;
use Illuminate\Database\Seeder;

class PostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Posting::factory()->count(5)->create();
    }
}
