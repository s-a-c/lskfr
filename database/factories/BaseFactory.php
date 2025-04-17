<?php

declare(strict_types=1);

namespace Database\Factories;

use Database\Factories\Traits\WithSoftDeletes;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Base factory class that includes common functionality for all factories.
 *
 * This abstract class provides a foundation for all factories in the application,
 * implementing common traits and methods that should be available across the system.
 *
 * Features included:
 * - Soft delete functionality
 * - Active/inactive state management
 * - ULID generation
 * - Slug generation
 */
abstract class BaseFactory extends Factory
{
    use WithSoftDeletes;

    /**
     * Indicate that the model's is_active/active column should be true.
     *
     * @return static
     */
    public function active(): static
    {
        return $this->state(function (array $attributes) {
            // Check which active column the model uses
            if (property_exists($this->modelName(), 'is_active')) {
                return ['is_active' => true];
            }

            return ['active' => true];
        });
    }

    /**
     * Indicate that the model's is_active/active column should be false.
     *
     * @return static
     */
    public function inactive(): static
    {
        return $this->state(function (array $attributes) {
            // Check which active column the model uses
            if (property_exists($this->modelName(), 'is_active')) {
                return ['is_active' => false];
            }

            return ['active' => false];
        });
    }

    /**
     * Set a specific ULID for the model.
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
     * Set a specific slug for the model.
     *
     * @param string|null $slug The slug to use (or generate from name if null)
     * @return static
     */
    public function withSlug(?string $slug = null): static
    {
        return $this->state(function (array $attributes) use ($slug) {
            if ($slug !== null) {
                return ['slug' => $slug];
            }

            // If no slug provided but name exists, generate from name
            if (isset($attributes['name'])) {
                return ['slug' => Str::slug($attributes['name'])];
            }

            // Otherwise generate a random slug
            return ['slug' => Str::slug($this->faker->words(3, true))];
        });
    }
}
