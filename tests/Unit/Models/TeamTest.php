<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Team;
use App\Models\User;
use Tests\TestCase;

class TeamTest extends TestCase
{
    public function testTeamCreation(): void
    {
        // Arrange
        $teamData = [
            'name' => 'Test Team',
            'description' => 'A team for testing',
        ];

        // Act
        $team = Team::create($teamData);

        // Assert
        $this->assertInstanceOf(Team::class, $team);
        $this->assertEquals('Test Team', $team->name);
        $this->assertEquals('A team for testing', $team->description);
        $this->assertNotNull($team->ulid); // Assuming BaseModel ULID functionality
    }

    public function testTeamUserRelationship(): void
    {
        // Arrange
        $team = Team::factory()->create();
        $user = User::factory()->create();

        // Act
        $team->users()->attach($user);

        // Assert
        $this->assertTrue($team->users->contains($user));
        $this->assertInstanceOf(User::class, $team->users->first());
    }

    public function testTeamOwnerRelationship(): void
    {
        // Arrange
        $owner = User::factory()->create();

        // Act
        $team = Team::factory()->create([
                                            'owner_id' => $owner->id
                                        ]);

        // Assert
        $this->assertInstanceOf(User::class, $team->owner);
        $this->assertEquals($owner->id, $team->owner->id);
    }

    public function testActiveScope(): void
    {
        // Arrange
        Team::factory()->create(['is_active' => false]);
        $activeTeam = Team::factory()->create(['is_active' => true]);

        // Act
        $result = Team::active()->get();

        // Assert
        $this->assertCount(1, $result);
        $this->assertEquals($activeTeam->id, $result->first()->id);
    }

    public function testSlugGeneration(): void
    {
        // Arrange & Act
        $team = Team::create([
                                 'name' => 'Test Team Slug',
                                 'description' => 'Testing slug generation'
                             ]);

        // Assert
        $this->assertEquals('test-team-slug', $team->slug);
    }
}
