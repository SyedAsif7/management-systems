<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotesAndTestTogglesToLiveSessions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('live_sessions')) {
            Schema::table('live_sessions', function (Blueprint $table) {
                if (!Schema::hasColumn('live_sessions', 'notes_enabled')) {
                    $table->boolean('notes_enabled')->default(false)->after('teacher_notes');
                }
                if (!Schema::hasColumn('live_sessions', 'test_enabled')) {
                    $table->boolean('test_enabled')->default(false)->after('test_questions');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('live_sessions')) {
            Schema::table('live_sessions', function (Blueprint $table) {
                if (Schema::hasColumn('live_sessions', 'notes_enabled')) {
                    $table->dropColumn('notes_enabled');
                }
                if (Schema::hasColumn('live_sessions', 'test_enabled')) {
                    $table->dropColumn('test_enabled');
                }
            });
        }
    }
}
