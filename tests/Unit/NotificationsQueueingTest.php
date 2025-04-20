<?php
declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\TeamInvitationNotification;
use App\Models\TeamInvitation;
use PHPUnit\Framework\Attributes\Test;

/**
 * Ensure that Notifications are queued correctly with the proper queue name.
 */
class NotificationsQueueingTest extends TestCase
{
    #[Test]
    public function team_invitation_notification_is_queueable_and_on_correct_queue(): void
    {
        $invitation = TeamInvitation::factory()->make();
        $notification = new TeamInvitationNotification($invitation);

        $this->assertInstanceOf(ShouldQueue::class, $notification);
        $this->assertSame('notifications', $notification->queue);
    }
}