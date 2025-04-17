<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftDeletesTest extends TestCase
{
    use RefreshDatabase;

    public function test_soft_deletes_are_working_for_user_model()
    {
        $user = User::factory()->create();
        
        // Get the user ID for later reference
        $userId = $user->id;
        
        // Delete the user
        $user->delete();
        
        // The user should not be found with a normal query
        $this->assertNull(User::find($userId));
        
        // The user should be found with withTrashed()
        $this->assertNotNull(User::withTrashed()->find($userId));
        
        // The user should have a deleted_at timestamp
        $this->assertNotNull(User::withTrashed()->find($userId)->deleted_at);
    }
}
