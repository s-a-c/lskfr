<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            // Add parent-child hierarchy
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('teams')
                  ->cascadeOnDelete()
                  ->after('id');
            // Active flag for soft deactivation
            $table->boolean('is_active')
                  ->default(true)
                  ->after('description');
            // Control whether invitees can create subteams
            $table->boolean('allow_subteams')
                  ->default(true)
                  ->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'is_active', 'allow_subteams']);
        });
    }
};