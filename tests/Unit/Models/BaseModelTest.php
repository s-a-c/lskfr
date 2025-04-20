<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Sluggable\SlugOptions;
use Tests\TestCase;

class BaseModelTest extends TestCase
{
    protected $testModel;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a concrete implementation of BaseModel for testing
        $this->testModel = new class extends BaseModel {
            protected $table = 'test_models';
            protected $fillable = ['name', 'email', 'is_active'];

            protected function hasColumn(string $column): bool
            {
                return in_array($column, ['is_active', 'slug', 'ulid']);
            }

            public function rules(): array
            {
                return [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email',
                ];
            }

            public function getSlugOptions(): SlugOptions
            {
                return SlugOptions::create()
                                  ->generateSlugsFrom('name')
                                  ->saveSlugsTo('slug');
            }
        };

        // Create test table
        Schema::create('test_models', function ($table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('slug')->nullable();
            $table->string('ulid')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('test_models');
        parent::tearDown();
    }

    #[Test]
    public function ulidIsGeneratedOnCreation(): void
    {
        // Arrange & Act
        $model = $this->testModel->newInstance([
                                                   'name' => 'Test Model',
                                                   'email' => 'test@example.com'
                                               ]);
        $model->save();

        // Assert
        $this->assertNotNull($model->ulid);
        $this->assertIsString($model->ulid);
        $this->assertEquals(26, strlen($model->ulid));
    }

    #[Test]
    public function activeScope(): void
    {
        // Arrange
        $inactive = $this->testModel->newInstance([
                                                      'name' => 'Inactive Model',
                                                      'email' => 'inactive@example.com',
                                                      'is_active' => false
                                                  ]);
        $inactive->save();

        $active = $this->testModel->newInstance([
                                                    'name' => 'Active Model',
                                                    'email' => 'active@example.com',
                                                    'is_active' => true
                                                ]);
        $active->save();

        // Act
        $result = $this->testModel->active()->get();

        // Assert
        $this->assertCount(1, $result);
        $this->assertTrue($result->first()->is_active);
        $this->assertEquals('Active Model', $result->first()->name);
    }

    #[Test]
    public function slugGeneration(): void
    {
        // Arrange & Act
        $model = $this->testModel->newInstance([
                                                   'name' => 'Test Slug Generation',
                                                   'email' => 'slug@example.com'
                                               ]);
        $model->save();

        // Assert
        $this->assertEquals('test-slug-generation', $model->slug);
    }

    #[Test]
    public function validationRules(): void
    {
        // Arrange
        $model = $this->testModel->newInstance();

        // Act
        $rules = $model->rules();

        // Assert
        $this->assertIsArray($rules);
        $this->assertArrayHasKey('name', $rules);
        $this->assertArrayHasKey('email', $rules);
        $this->assertEquals('required|string|max:255', $rules['name']);
        $this->assertEquals('required|email', $rules['email']);
    }
}
