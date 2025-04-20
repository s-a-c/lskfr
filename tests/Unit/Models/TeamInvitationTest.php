<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\TeamInvitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeamInvitationTest extends TestCase
{
    public function testTeamInvitationCreation(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $data = [
            'team_id' => $team->id,
            'email' => 'invited@example.com',
            'role' => 'member',
            'token' => Str::random(40),
        ];

        // Act
        $invitation = TeamInvitation::create($data);

        // Assert
        $this->assertInstanceOf(TeamInvitation::class, $invitation);
        $this->assertEquals('invited@example.com', $invitation->email);
        $this->assertEquals('member', $invitation->role);
        $this->assertNotNull($invitation->token);
        $this->assertNotNull($invitation->ulid); // Assuming BaseModel ULID functionality
    }

    public function testTeamRelationship(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $invitation = TeamInvitation::factory()->create([
                                                            'team_id' => $team->id
                                                        ]);

        // Act & Assert
        $this->assertInstanceOf(Team::class, $invitation->team);
        $this->assertEquals($team->id, $invitation->team->id);
    }

    public function testPendingScope(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $acceptedInvitation = TeamInvitation::factory()->create([
                                                                    'team_id' => $team->id,
                                                                    'accepted_at' => now()
                                                                ]);

        $pendingInvitation = TeamInvitation::factory()->create([
                                                                   'team_id' => $team->id,
                                                                   'accepted_at' => null
                                                               ]);

        // Act
        $pendingInvitations = TeamInvitation::pending()->get();

        // Assert
        $this->assertTrue($pendingInvitations->contains($pendingInvitation));
        $this->assertFalse($pendingInvitations->contains($acceptedInvitation));
    }

    public function testExpiredScope(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $activeInvitation = TeamInvitation::factory()->create([
                                                                  'team_id' => $team->id,
                                                                  'created_at' => now()
                                                              ]);

        $expiredInvitation = TeamInvitation::factory()->create([
                                                                   'team_id' => $team->id,
                                                                   'created_at' => now()->subDays(8) // Assuming 7 days expiration
                                                               ]);

        // Act
        $expiredInvitations = TeamInvitation::expired()->get();

        // Assert
        $this->assertTrue($expiredInvitations->contains($expiredInvitation));
        $this->assertFalse($expiredInvitations->contains($activeInvitation));
    }

    public function testAcceptInvitation(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $invitation = TeamInvitation::factory()->create([
                                                            'team_id' => $team->id,
                                                            'email' => $user->email,
                                                            'accepted_at' => null
                                                        ]);

        // Act
        $invitation->accept($user);

        // Assert
        $this->assertNotNull($invitation->accepted_at);
        $this->assertTrue($team->users->contains($user));
    }

    public function testIsExpired(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $invitation = TeamInvitation::factory()->create([
                                                            'team_id' => $team->id,
                                                            'created_at' => now()->subDays(8) // Assuming 7 days expiration
                                                        ]);

        // Act & Assert
        $this->assertTrue($invitation->isExpired());

        // Arrange for non-expired invitation
        $invitation->created_at = now()->subDays(3);
        $invitation->save();

        // Act & Assert
        $this->assertFalse($invitation->isExpired());
    }
}
