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
        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['event_id', 'slug'], 'uq_event_categories_event_slug');
            $table->index(['event_id', 'sort_order'], 'idx_event_categories_event_sort');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('event_id')
                ->constrained('event_categories')
                ->nullOnDelete();

            $table->index(['event_id', 'category_id'], 'idx_candidates_event_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex('idx_candidates_event_category');
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('event_categories');
    }
};
