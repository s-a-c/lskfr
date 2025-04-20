<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TeamTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_generates_ulid_and_slug_on_creation(): void
    {
        $team = Team::factory()->create(["name" => "Awesome Team"]);
        $this->assertNotNull($team->ulid);
        $this->assertTrue(Str::isUlid($team->ulid));
        $this->assertEquals('awesome-team', $team->slug);
    }

    /** @test */
    public function it_can_have_members_attached_and_detached(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();

        $this->assertFalse($team->hasMember($user));
        $team->addMember($user, 'admin');
        $this->assertTrue($team->hasMember($user));
        $this->assertEquals('admin', $team->members()->where('user_id', $user->id)->first()->pivot->role);

        $team->removeMember($user);
        $this->assertFalse($team->hasMember($user));
    }
}
