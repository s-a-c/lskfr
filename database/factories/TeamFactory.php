<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Factory for the Team model.
 *
 * @extends BaseFactory<\App\Models\Team>
 */
class TeamFactory extends BaseFactory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Team::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company();
        return [
            'ulid'           => (string) Str::ulid(),
            'name'           => $name,
            'slug'           => Str::slug($name),
            'description'    => $this->faker->sentence(),
            'owner_id'       => User::factory(),
            'parent_id'      => null,
            'is_active'      => $this->faker->boolean(90),
            'allow_subteams' => $this->faker->boolean(80),
        ];
    }
}
