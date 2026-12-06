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
        Schema::table('events', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_events_status_created');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->index(['event_id', 'candidate_number'], 'idx_candidates_event_number');
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->index(['event_id', 'payment_status', 'voted_at'], 'idx_votes_event_status_voted');
            $table->index(['candidate_id', 'payment_status'], 'idx_votes_candidate_status');
            $table->index(['event_id', 'voter_identifier'], 'idx_votes_event_voter');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->index(['status', 'published_at'], 'idx_articles_status_published');
            $table->index(['status', 'category'], 'idx_articles_status_category');
            $table->index(['status', 'views_count'], 'idx_articles_status_views');
        });

        Schema::table('otps', function (Blueprint $table) {
            $table->index(['email', 'event_id'], 'idx_otps_email_event');
        });

        Schema::table('tokens', function (Blueprint $table) {
            $table->index(['event_id', 'is_used'], 'idx_tokens_event_used');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex('idx_events_status_created');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex('idx_candidates_event_number');
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('idx_votes_event_status_voted');
            $table->dropIndex('idx_votes_candidate_status');
            $table->dropIndex('idx_votes_event_voter');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('idx_articles_status_published');
            $table->dropIndex('idx_articles_status_category');
            $table->dropIndex('idx_articles_status_views');
        });

        Schema::table('otps', function (Blueprint $table) {
            $table->dropIndex('idx_otps_email_event');
        });

        Schema::table('tokens', function (Blueprint $table) {
            $table->dropIndex('idx_tokens_event_used');
        });
    }
};
