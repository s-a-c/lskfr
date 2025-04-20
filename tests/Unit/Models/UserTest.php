<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Team;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function testUserCreation(): void
    {
        // Arrange
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ];

        // Act
        $user = User::create($userData);

        // Assert
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertNotNull($user->ulid); // Assuming BaseModel ULID functionality
    }

    public function testUserTeamRelationship(): void
    {
        // Arrange
        $user = User::factory()->create();
        $team = Team::factory()->create();

        // Act
        $user->teams()->attach($team);

        // Assert
        $this->assertTrue($user->teams->contains($team));
        $this->assertInstanceOf(Team::class, $user->teams->first());
    }

    public function testUserOwnedTeamsRelationship(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $team = Team::factory()->create([
                                            'owner_id' => $user->id
                                        ]);

        // Assert
        $this->assertTrue($user->ownedTeams->contains($team));
        $this->assertEquals($team->id, $user->ownedTeams->first()->id);
    }

    public function testActiveScope(): void
    {
        // Arrange
        User::factory()->create(['is_active' => false]);
        $activeUser = User::factory()->create(['is_active' => true]);

        // Act
        $result = User::active()->get();

        // Assert
        $this->assertCount(1, $result);
        $this->assertEquals($activeUser->id, $result->first()->id);
    }

    public function testEmailVerificationAttributes(): void
    {
        // Arrange
        $user = User::factory()->create([
                                            'email_verified_at' => null
                                        ]);

        // Assert
        $this->assertFalse($user->hasVerifiedEmail());

        // Act
        $user->email_verified_at = now();
        $user->save();

        // Assert
        $this->assertTrue($user->hasVerifiedEmail());
    }
}
