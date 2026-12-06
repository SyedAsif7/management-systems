<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalizedPushNotificationsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('push_notifications')) {
            Schema::create('push_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sender_id')->nullable();
                $table->string('title', 200);
                $table->text('message');
                $table->string('target_type', 40)->default('students'); // students, batch, course, all_students
                $table->json('target_meta')->nullable();
                $table->string('action_url', 500)->nullable();
                $table->string('action_label', 60)->nullable();
                $table->string('priority', 20)->default('normal'); // normal, important, urgent
                $table->unsignedInteger('recipients_count')->default(0);
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('push_notification_recipients')) {
            Schema::create('push_notification_recipients', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('push_notification_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('personalized_title', 220)->nullable();
                $table->text('personalized_message')->nullable();
                $table->boolean('is_pushed')->default(false);
                $table->timestamp('pushed_at')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->unique(['push_notification_id', 'user_id'], 'uniq_push_recipient');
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
        Schema::dropIfExists('push_notification_recipients');
        Schema::dropIfExists('push_notifications');
    }
}
