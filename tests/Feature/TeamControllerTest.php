<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use PHPUnit\Framework\Attributes\Test;

/**
 * Feature tests for TeamController endpoints and authorization.
 */
class TeamControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Disable CSRF middleware for test requests
        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    #[Test]
    public function non_admin_cannot_create_root_team(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)
             ->post('/teams', [
                 'name' => 'Root Team',
                 'slug' => 'root-team',
             ])
             ->assertStatus(403);
    }

    #[Test]
    public function super_admin_can_create_root_team(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
             ->post('/teams', [
                 'name' => 'Top Team',
                 'slug' => 'top-team',
             ])
             ->assertRedirect('/teams');

        $this->assertDatabaseHas('teams', ['slug' => 'top-team']);
    }

    #[Test]
    public function member_can_create_subteam_under_own_team(): void
    {
        $owner = User::factory()->create();
        $team = Team::factory()->create(['allow_subteams' => true, 'owner_id' => $owner->id]);
        $team->addMember($owner);

        $this->actingAs($owner)
             ->post('/teams', [
                 'name' => 'Sub Team',
                 'slug' => 'sub-team',
                 'parent_id' => $team->id,
             ])
             ->assertRedirect('/teams');

        $this->assertDatabaseHas('teams', ['slug' => 'sub-team', 'parent_id' => $team->id]);
    }

    #[Test]
    public function non_member_cannot_create_subteam(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create(['allow_subteams' => true]);

        $this->actingAs($user)
             ->post('/teams', [
                 'name' => 'Another Sub',
                 'slug' => 'another-sub',
                 'parent_id' => $team->id,
             ])
             ->assertStatus(403);
    }
}
