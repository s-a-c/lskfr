<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_has_teams_relation(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create();
        $team->addMember($user);

        $this->assertInstanceOf(BelongsToMany::class, $user->teams());
        $this->assertTrue($user->teams->contains($team));
    }

    /** @test */
    public function setting_current_team_checks_membership_and_persists(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create();
        $team->addMember($user);

        $user->setCurrentTeam($team);
        $this->assertEquals($team->id, $user->current_team_id);
        $this->assertInstanceOf(Team::class, $user->currentTeam);
        $this->assertTrue($user->currentTeam->is($team));

        $this->expectException(InvalidArgumentException::class);
        $otherTeam = Team::factory()->create();
        $user->setCurrentTeam($otherTeam);
    }

    /** @test */
    public function current_team_is_cleared_when_membership_removed(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create();
        $team->addMember($user);
        $user->setCurrentTeam($team);

        $team->removeMember($user);
        $this->assertNull($user->fresh()->current_team_id);
    }
}
