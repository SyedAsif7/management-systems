<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhanceLiveSessionsWithNotesAndTests extends Migration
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
                if (!Schema::hasColumn('live_sessions', 'duration_minutes')) {
                    $table->unsignedInteger('duration_minutes')->nullable()->default(60);
                }
                if (!Schema::hasColumn('live_sessions', 'teacher_name')) {
                    $table->string('teacher_name')->nullable();
                }
                if (!Schema::hasColumn('live_sessions', 'teacher_notes')) {
                    $table->json('teacher_notes')->nullable();
                }
                if (!Schema::hasColumn('live_sessions', 'test_title')) {
                    $table->string('test_title')->nullable();
                }
                if (!Schema::hasColumn('live_sessions', 'test_duration_minutes')) {
                    $table->unsignedInteger('test_duration_minutes')->nullable()->default(10);
                }
                if (!Schema::hasColumn('live_sessions', 'test_questions')) {
                    $table->json('test_questions')->nullable();
                }
            });
        }

        if (!Schema::hasTable('live_class_test_attempts')) {
            Schema::create('live_class_test_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('live_session_id')->nullable();
                $table->string('test_key')->index();
                $table->unsignedInteger('score')->default(0);
                $table->unsignedInteger('total_questions')->default(0);
                $table->json('answers')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('live_class_test_attempts');

        if (Schema::hasTable('live_sessions')) {
            Schema::table('live_sessions', function (Blueprint $table) {
                $cols = ['duration_minutes', 'teacher_name', 'teacher_notes', 'test_title', 'test_duration_minutes', 'test_questions'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('live_sessions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
