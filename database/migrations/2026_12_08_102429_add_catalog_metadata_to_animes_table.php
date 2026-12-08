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
        Schema::table('animes', function (Blueprint $table) {
            $table->string('source')->nullable()->after('id');
            $table->string('external_id')->nullable()->after('source');
            $table->decimal('rating', 4, 2)->nullable()->after('release_year');
            $table->string('subtype')->nullable()->after('status');
            $table->unsignedSmallInteger('episode_count')->nullable()->after('subtype');
            $table->unsignedInteger('popularity_rank')->nullable()->after('rating');
            $table->unsignedInteger('rating_rank')->nullable()->after('popularity_rank');
            $table->json('streaming_links')->nullable()->after('rating_rank');
            $table->timestamp('source_updated_at')->nullable()->after('streaming_links');
            $table->unique(['source', 'external_id']);
            $table->index(['status', 'release_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animes', function (Blueprint $table) {
            $table->dropUnique(['source', 'external_id']);
            $table->dropIndex(['status', 'release_year']);
            $table->dropColumn([
                'source',
                'external_id',
                'rating',
                'subtype',
                'episode_count',
                'popularity_rank',
                'rating_rank',
                'streaming_links',
                'source_updated_at',
            ]);
        });
    }
};
