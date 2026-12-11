<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan tabel music_tracks (daftar lagu preset di database)
     * serta kolom audio preset & custom upload MP3 pada tabel invitations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('music_tracks')) {
            Schema::create('music_tracks', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('artist')->nullable();
                $table->string('culture_tag', 50)->nullable()->index();
                $table->string('file_path');
                $table->unsignedInteger('duration_seconds')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('invitations', function (Blueprint $table) {
            if (!Schema::hasColumn('invitations', 'music_track_id')) {
                $table->foreignId('music_track_id')
                    ->nullable()
                    ->after('youtube_music_url')
                    ->constrained('music_tracks')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('invitations', 'custom_music_path')) {
                $table->string('custom_music_path')->nullable()->after('music_track_id');
            }
            if (!Schema::hasColumn('invitations', 'custom_music_title')) {
                $table->string('custom_music_title')->nullable()->after('custom_music_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            if (Schema::hasColumn('invitations', 'music_track_id')) {
                $table->dropConstrainedForeignId('music_track_id');
            }
            $cols = array_filter([
                Schema::hasColumn('invitations', 'custom_music_path') ? 'custom_music_path' : null,
                Schema::hasColumn('invitations', 'custom_music_title') ? 'custom_music_title' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('music_tracks');
    }
};
