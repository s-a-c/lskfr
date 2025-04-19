<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamInvitation;

/**
 * Seeder for team invitations.
 */
class TeamInvitationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample team invitations
        TeamInvitation::factory()->count(10)->create();
    }
}