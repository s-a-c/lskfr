<?php

namespace Database\Factories\Traits;

/**
 * Trait WithSoftDeletes
 * 
 * This trait ensures that factories can create models with soft delete functionality.
 */
trait WithSoftDeletes
{
    /**
     * Indicate that the model's deleted_at column should be null.
     *
     * @return static
     */
    public function notTrashed()
    {
        return $this->state(function (array $attributes) {
            return [
                'deleted_at' => null,
            ];
        });
    }
    
    /**
     * Indicate that the model's deleted_at column should be set to a timestamp.
     *
     * @return static
     */
    public function trashed()
    {
        return $this->state(function (array $attributes) {
            return [
                'deleted_at' => now(),
            ];
        });
    }
}
