<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\TeamInvitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Factory for the TeamInvitation model.
 *
 * @extends BaseFactory<\App\Models\TeamInvitation>
 */
class TeamInvitationFactory extends BaseFactory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TeamInvitation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id'        => Team::factory(),
            'email'          => $this->faker->unique()->safeEmail(),
            'token'          => Str::random(64),
            'allow_subteams' => $this->faker->boolean(80),
            'expires_at'     => $this->faker->dateTimeBetween('now', '+2 weeks'),
            'invited_by'     => User::factory(),
        ];
    }
}