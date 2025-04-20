<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_active' => true,
            'ulid' => (string) Str::ulid(),
            'current_team_id' => null, // Initialize with no current team
        ];
    }

    /**
     * Indicate that the user is verified.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Indicate that the user is unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
        ]);
    }

    /**
     * Indicate that the user is not an admin.
     */
    public function notAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => false,
        ]);
    }

    /**
     * Indicate that the user is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the user is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Set a specific ULID for the user.
     *
     * @param string|null $ulid The ULID to use (or generate a new one if null)
     * @return static
     */
    public function withUlid(?string $ulid = null): static
    {
        return $this->state(function (array $attributes) use ($ulid) {
            return [
                'ulid' => $ulid ?? (string) Str::ulid(),
            ];
        });
    }

    /**
     * Configure the user with a current team and ensure they are added to the team.
     *
     * @param Team|null $team The team to set as current (or create new if null)
     * @param string $role The role of the user in the team
     * @return static
     */
    public function withCurrentTeam(?Team $team = null, string $role = 'member'): static
    {
        return $this->afterCreating(function (User $user) use ($team, $role) {
            // Create a team if one wasn't provided
            $currentTeam = $team ?? Team::factory()->create([
                                                                'owner_id' => $user->id,
                                                            ]);

            // Set the current team for the user
            $user->current_team_id = $currentTeam->id;
            $user->save();

            // Ensure the user is added to the team_users table if not already
            if (!$user->teams->contains($currentTeam->id)) {
                // If user is the owner, set role as 'owner', otherwise use provided role
                $userRole = $currentTeam->owner_id === $user->id ? 'owner' : $role;

                $user->teams()->attach($currentTeam, ['role' => $userRole]);
            }
        });
    }
}
