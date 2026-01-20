<?php

namespace Database\Seeders;

use App\Models\Fact;
use Illuminate\Database\Seeder;

class FactsTableSeeder extends Seeder
{
    public function run()
    {
        // Create or update the facts record
        Fact::create([
            'happy_clients' => 0,
            'projects_done' => 0,
            'win_awards' => 0,
        ]);
    }
}
