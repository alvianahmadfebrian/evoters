<?php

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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('event_id')
                ->nullable()
                ->after('role')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->index(['role', 'event_id'], 'idx_users_role_event');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_event');
            $table->dropConstrainedForeignId('event_id');
        });
    }
};
