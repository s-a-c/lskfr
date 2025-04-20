<?php
declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\TeamInvitationMail;
use App\Models\TeamInvitation;
use PHPUnit\Framework\Attributes\Test;

/**
 * Ensure that Mailables are queued correctly with the proper queue name.
 */
class MailablesQueueingTest extends TestCase
{
    #[Test]
    public function team_invitation_mail_is_queueable_and_on_correct_queue(): void
    {
        $invitation = TeamInvitation::factory()->make();
        $mail = new TeamInvitationMail($invitation);

        $this->assertInstanceOf(ShouldQueue::class, $mail);
        $this->assertSame('mailables', $mail->queue);
    }
}