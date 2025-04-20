<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\TeamUser;
use App\Models\Team;
use App\Models\User;
use Tests\TestCase;

class TeamUserTest extends TestCase
{
    public function testTeamUserCreation(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $data = [
            'team_id' => $team->id,
            'user_id' => $user->id,
            'role' => 'member',
        ];

        // Act
        $teamUser = TeamUser::create($data);

        // Assert
        $this->assertInstanceOf(TeamUser::class, $teamUser);
        $this->assertEquals($team->id, $teamUser->team_id);
        $this->assertEquals($user->id, $teamUser->user_id);
        $this->assertEquals('member', $teamUser->role);
        $this->assertNotNull($teamUser->ulid); // Assuming BaseModel ULID functionality
    }

    public function testTeamRelationship(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $teamUser = TeamUser::factory()->create([
                                                    'team_id' => $team->id,
                                                    'user_id' => $user->id,
                                                ]);

        // Act & Assert
        $this->assertInstanceOf(Team::class, $teamUser->team);
        $this->assertEquals($team->id, $teamUser->team->id);
    }

    public function testUserRelationship(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $teamUser = TeamUser::factory()->create([
                                                    'team_id' => $team->id,
                                                    'user_id' => $user->id,
                                                ]);

        // Act & Assert
        $this->assertInstanceOf(User::class, $teamUser->user);
        $this->assertEquals($user->id, $teamUser->user->id);
    }

    public function testAdminScope(): void
    {
        // Arrange
        $team = Team::factory()->create();

        $memberUser = User::factory()->create();
        $memberTeamUser = TeamUser::factory()->create([
                                                          'team_id' => $team->id,
                                                          'user_id' => $memberUser->id,
                                                          'role' => 'member'
                                                      ]);

        $adminUser = User::factory()->create();
        $adminTeamUser = TeamUser::factory()->create([
                                                         'team_id' => $team->id,
                                                         'user_id' => $adminUser->id,
                                                         'role' => 'admin'
                                                     ]);

        // Act
        $adminTeamUsers = TeamUser::admin()->get();

        // Assert
        $this->assertTrue($adminTeamUsers->contains($adminTeamUser));
        $this->assertFalse($adminTeamUsers->contains($memberTeamUser));
    }

    public function testIsAdmin(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $teamUser = TeamUser::factory()->create([
                                                    'team_id' => $team->id,
                                                    'user_id' => $user->id,
                                                    'role' => 'admin'
                                                ]);

        // Act & Assert
        $this->assertTrue($teamUser->isAdmin());

        // Change role
        $teamUser->role = 'member';
        $teamUser->save();

        // Act & Assert
        $this->assertFalse($teamUser->isAdmin());
    }

    public function testIsMember(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $teamUser = TeamUser::factory()->create([
                                                    'team_id' => $team->id,
                                                    'user_id' => $user->id,
                                                    'role' => 'member'
                                                ]);

        // Act & Assert
        $this->assertTrue($teamUser->isMember());

        // Change role
        $teamUser->role = 'admin';
        $teamUser->save();

        // Act & Assert
        $this->assertFalse($teamUser->isMember());
    }
}
