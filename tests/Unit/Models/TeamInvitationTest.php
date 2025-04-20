<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\TeamInvitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TeamInvitationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function generate_token_returns_64_characters(): void
    {
        $token = TeamInvitation::generateToken();
        $this->assertTrue(is_string($token));
        $this->assertCount(64, str_split($token));
    }

    /** @test */
    public function has_expired_detects_past_expires_at(): void
    {
        $inv = new TeamInvitation();
        $inv->expires_at = now()->subDay();
        $this->assertTrue($inv->hasExpired());

        $inv->expires_at = now()->addDay();
        $this->assertFalse($inv->hasExpired());
    }

    /** @test */
    public function accept_marks_accepted_at(): void
    {
        $inv = TeamInvitation::factory()->make();
        $this->assertNull($inv->accepted_at);
        $inv->accept();
        $this->assertNotNull($inv->accepted_at);
    }
}
