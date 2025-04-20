<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use App\Models\TeamInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;

/**
 * Feature tests for team invitation flows.
 */
class TeamInvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Disable CSRF for test
        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    #[Test]
    public function non_owner_cannot_send_invitation(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user)
             ->post("/teams/{$team->id}/invite", [
                 'email' => 'invitee@example.com',
             ])
             ->assertStatus(403);
    }

    #[Test]
    public function owner_can_send_invitation(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $team = Team::factory()->create(['owner_id' => $owner->id]);
        // ensure owner is a member
        $team->addMember($owner);

        $this->actingAs($owner)
             ->post("/teams/{$team->id}/invite", [
                 'email' => 'new@example.com',
                 'allow_subteams' => false,
             ])
             ->assertRedirect();

        $this->assertDatabaseHas('team_invitations', [
            'team_id' => $team->id,
            'email'   => 'new@example.com',
            'allow_subteams' => false,
        ]);
    }

    #[Test]
    public function invitation_requires_email(): void
    {
        $owner = User::factory()->create(['is_admin' => true]);
        $team = Team::factory()->create(['owner_id' => $owner->id]);
        $team->addMember($owner);

        $this->actingAs($owner)
             ->post("/teams/{$team->id}/invite", [])
             ->assertSessionHasErrors('email');
    }

    #[Test]
    public function accept_expired_invitation_forbids(): void
    {
        $inv = TeamInvitation::factory()->create([
                                                     'expires_at' => now()->subDay(),
                                                 ]);
        $user = User::factory()->create(['email' => $inv->email]);

        $this->actingAs($user)
             ->get("/invite/accept/{$inv->token}")
             ->assertStatus(403);
    }

    #[Test]
    public function accept_wrong_user_forbids(): void
    {
        $inv = TeamInvitation::factory()->create([
                                                     'expires_at' => now()->addDay(),
                                                 ]);
        $other = User::factory()->create();

        $this->actingAs($other)
             ->get("/invite/accept/{$inv->token}")
             ->assertStatus(403);
    }

    #[Test]
    public function accept_valid_invitation_adds_member(): void
    {
        $inv = TeamInvitation::factory()->create([
                                                     'expires_at' => now()->addDay(),
                                                 ]);
        $user = User::factory()->create(['email' => $inv->email]);
        $team = Team::find($inv->team_id);

        $this->actingAs($user)
             ->get("/invite/accept/{$inv->token}")
             ->assertRedirect('/teams');

        $this->assertDatabaseHas('team_users', [
            'team_id' => $team->id,
            'user_id' => $user->id,
        ]);
        $this->assertNotNull(TeamInvitation::find($inv->id)->accepted_at);
    }
}
