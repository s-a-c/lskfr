<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use App\Models\TeamInvitation;
use App\Notifications\TeamInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\AnonymousNotifiable;
use PHPUnit\Framework\Attributes\Test;

class InvitationFlowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function team_owner_can_send_invitation_and_notification_is_sent(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $team = Team::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)
             ->post(route('teams.invitations.send', $team), [
                 'email' => 'invitee@example.com',
                 'allow_subteams' => false,
             ])
             ->assertRedirect();

        $this->assertDatabaseHas('team_invitations', [
            'team_id' => $team->id,
            'email' => 'invitee@example.com',
        ]);

        Notification::assertSentTo(
            new AnonymousNotifiable,
            TeamInvitationNotification::class,
            function ($notification, $channels, $notifiable) {
                return $notifiable->routes['mail'] === 'invitee@example.com';
            }
        );
    }

    #[Test]
    public function invited_user_can_accept_invitation(): void
    {
        $owner = User::factory()->create();
        $team = Team::factory()->create(['owner_id' => $owner->id]);
        $invitee = User::factory()->create(['email' => 'foo@bar.com']);

        $invitation = TeamInvitation::create([
                                                 'team_id' => $team->id,
                                                 'email' => $invitee->email,
                                                 'token' => TeamInvitation::generateToken(),
                                                 'allow_subteams' => true,
                                                 'expires_at' => now()->addDay(),
                                                 'invited_by' => $owner->id,
                                             ]);

        $this->actingAs($invitee)
             ->get(route('invitations.accept', ['token' => $invitation->token]))
             ->assertRedirect(route('home'));

        $this->assertDatabaseHas('team_users', [
            'team_id' => $team->id,
            'user_id' => $invitee->id,
        ]);
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    #[Test]
    public function cannot_accept_if_expired(): void
    {
        $owner = User::factory()->create();
        $team = Team::factory()->create(['owner_id' => $owner->id]);
        $invitee = User::factory()->create(['email' => 'dead@invite.com']);

        $invitation = TeamInvitation::create([
                                                 'team_id' => $team->id,
                                                 'email' => $invitee->email,
                                                 'token' => TeamInvitation::generateToken(),
                                                 'allow_subteams' => true,
                                                 'expires_at' => now()->subDay(),
                                                 'invited_by' => $owner->id,
                                             ]);

        $this->actingAs($invitee)
             ->get(route('invitations.accept', ['token' => $invitation->token]))
             ->assertRedirect(route('home'))
             ->assertSessionHas('error', 'This invitation has expired.');
    }
}
