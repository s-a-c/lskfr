<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use Tests\TestCase;
use App\Models\Team;
use App\Models\User;
use App\Policies\TeamPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test suite for TeamPolicy.
 */
class TeamPolicyTest extends TestCase
{
    use RefreshDatabase;

    private TeamPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new TeamPolicy();
    }

    #[Test]
    public function view_any_allows_everyone(): void
    {
        $user = User::factory()->create();
        $this->assertTrue($this->policy->viewAny($user));
    }

    #[Test]
    public function view_allows_member_or_ancestor(): void
    {
        $root = Team::factory()->create();
        $child = Team::factory()->create(['parent_id' => $root->id]);
        $user = User::factory()->create();
        // attach user to root via pivot
        $root->addMember($user);
        $this->assertTrue($this->policy->view($user, $child));

        $other = User::factory()->create();
        $this->assertFalse($this->policy->view($other, $child));
    }

    #[Test]
    public function create_allows_super_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->assertTrue($this->policy->create($admin, null));
    }

    #[Test]
    public function create_denies_non_admin_root(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->assertFalse($this->policy->create($user, null));
    }

    #[Test]
    public function create_subteam_respects_membership_and_allowance(): void
    {
        $team = Team::factory()->create(['allow_subteams' => true]);
        $user = User::factory()->create();
        $team->addMember($user);
        $this->assertTrue($this->policy->create($user, $team));

        $team2 = Team::factory()->create(['allow_subteams' => false]);
        $team2->addMember($user);
        $this->assertFalse($this->policy->create($user, $team2));
    }

    #[Test]
    public function update_and_delete_allowed_for_owner_or_admin(): void
    {
        $team = Team::factory()->create();
        $owner = User::find($team->owner_id);
        $admin = User::factory()->create(['is_admin' => true]);
        $other = User::factory()->create();

        $this->assertTrue($this->policy->update($owner, $team));
        $this->assertTrue($this->policy->delete($owner, $team));

        $this->assertTrue($this->policy->update($admin, $team));
        $this->assertTrue($this->policy->delete($admin, $team));

        $this->assertFalse($this->policy->update($other, $team));
        $this->assertFalse($this->policy->delete($other, $team));
    }

    #[Test]
    public function manage_members_aliases_owner_or_admin(): void
    {
        $team = Team::factory()->create();
        $owner = User::find($team->owner_id);
        $admin = User::factory()->create(['is_admin' => true]);
        $other = User::factory()->create();

        $this->assertTrue($this->policy->manageMembers($owner, $team));
        $this->assertTrue($this->policy->manageMembers($admin, $team));
        $this->assertFalse($this->policy->manageMembers($other, $team));
    }
}
