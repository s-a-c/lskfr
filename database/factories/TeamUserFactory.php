<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\TeamUser;
use App\Models\Team;
use App\Models\User;

/**
 * Factory for the TeamUser pivot model.
 *
 * @extends BaseFactory<\App\Models\TeamUser>
 */
class TeamUserFactory extends BaseFactory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TeamUser::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'user_id' => User::factory(),
            'role'    => $this->faker->randomElement(['member', 'admin']),
        ];
    }
}