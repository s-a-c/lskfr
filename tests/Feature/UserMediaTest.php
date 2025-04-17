<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserMediaTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        // Disable Redis completely
        Config::set('database.redis.client', null);
        Config::set('cache.default', 'array');
        Config::set('cache.stores.array', ['driver' => 'array']);

        // Disable queue
        Config::set('queue.default', 'sync');

        // Configure the media disk for testing
        Storage::fake('media');

        // Ensure we're using the test database
        $this->app['config']->set('database.default', 'sqlite');
        $this->app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Run the migrations
        Artisan::call('migrate', ['--database' => 'sqlite']);

        // Ensure the media table exists
        if (!Schema::hasTable('media')) {
            Artisan::call('vendor:publish', [
                '--provider' => 'Spatie\\MediaLibrary\\MediaLibraryServiceProvider',
                '--tag' => 'migrations'
            ]);
            Artisan::call('migrate', ['--database' => 'sqlite']);
        }
    }

    public function test_user_can_have_avatar_url()
    {
        $user = User::factory()->create([
            'avatar' => 'https://example.com/avatar.jpg',
        ]);

        $this->assertEquals('https://example.com/avatar.jpg', $user->avatar_url);
    }

    public function test_user_can_upload_avatar_media()
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg');

        // Use the User model's built-in functionality
        $user->addMedia($file)
            ->toMediaCollection('avatar');

        $this->assertTrue($user->hasMedia('avatar'));
        $this->assertNotNull($user->getFirstMediaUrl('avatar'));
        $this->assertEquals($user->getFirstMediaUrl('avatar'), $user->avatar_url);
    }

    public function test_user_can_upload_animated_gif_avatar()
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.gif');

        // Use the User model's built-in functionality
        $user->addMedia($file)
            ->toMediaCollection('avatar');

        $this->assertTrue($user->hasMedia('avatar'));
        $this->assertNotNull($user->getFirstMediaUrl('avatar'));

        // Check that the media has the correct mime type
        $media = $user->getFirstMedia('avatar');
        $this->assertEquals('image/gif', $media->mime_type);
    }

    public function test_avatar_url_prioritizes_media_over_url()
    {
        $user = User::factory()->create([
            'avatar' => 'https://example.com/avatar.jpg',
        ]);

        $file = UploadedFile::fake()->image('new-avatar.jpg');

        // Use the User model's built-in functionality
        $user->addMedia($file)
            ->toMediaCollection('avatar');

        // The avatar_url should return the media URL, not the avatar field
        $this->assertNotEquals('https://example.com/avatar.jpg', $user->avatar_url);
        $this->assertEquals($user->getFirstMediaUrl('avatar'), $user->avatar_url);
    }

    public function test_user_can_get_avatar_thumbnail()
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg');

        // Use the User model's built-in functionality
        $user->addMedia($file)
            ->toMediaCollection('avatar');

        $this->assertNotNull($user->avatar_thumb_url);
        $this->assertStringContainsString('thumb', $user->avatar_thumb_url);
    }

    public function test_clearing_media_falls_back_to_avatar_url()
    {
        $user = User::factory()->create([
            'avatar' => 'https://example.com/avatar.jpg',
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg');

        // Add media to the user
        $user->addMedia($file->getRealPath())
            ->usingName('avatar')
            ->usingFileName('avatar.jpg')
            ->toMediaCollection('avatar');

        $user->refresh();

        // Initially, avatar_url should not be the avatar field
        $this->assertNotEquals('https://example.com/avatar.jpg', $user->avatar_url);

        // Clear the media collection
        $user->clearMediaCollection('avatar');
        $user->refresh();

        // Now avatar_url should fall back to the avatar field
        $this->assertEquals('https://example.com/avatar.jpg', $user->avatar_url);
    }
}
