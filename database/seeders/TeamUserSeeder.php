<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamUser;

/**
 * Seeds the team_users pivot table with sample associations.
 */
class TeamUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 random team-user associations
        TeamUser::factory()
            ->count(50)
            ->create();
    }
}
