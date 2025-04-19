<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

/**
 * Seeds the teams table with sample data.
 */
class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 teams with random data
        Team::factory()
            ->count(10)
            ->create();
    }
}
