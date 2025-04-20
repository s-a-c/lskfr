<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use App\Models\TeamUser;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TeamUserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function pivot_model_is_used_for_membership(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();

        $team->addMember($user, 'member');
        $member = $team->members()->where('user_id', $user->id)->first();
        $pivot = $member->pivot;

        $this->assertInstanceOf(TeamUser::class, $pivot);
        $this->assertEquals('member', $pivot->role);
    }
}
