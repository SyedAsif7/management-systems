<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrmCampaignsCommunityCouponsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Enquiries Table
        if (!Schema::hasTable('enquiries')) {
            Schema::create('enquiries', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->text('message');
                $table->string('status', 30)->default('new'); // new, contacted, resolved
                $table->unsignedInteger('user_id')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('email');
            });
        }

        // 2. AI Leads Table
        if (!Schema::hasTable('ai_leads')) {
            Schema::create('ai_leads', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('course_name')->nullable();
                $table->unsignedInteger('my_class_id')->nullable();
                $table->string('source', 50)->default('ai_assistant'); // ai_assistant, whatsapp_widget, checkout_abandoned, web_enquiry
                $table->string('status', 30)->default('new'); // new, contacted, converted, cold
                $table->text('notes')->nullable();
                $table->timestamp('last_activity')->nullable();
                $table->unsignedInteger('converted_user_id')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('source');
            });
        }

        // 3. Email Campaigns Table
        if (!Schema::hasTable('email_campaigns')) {
            Schema::create('email_campaigns', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title');
                $table->string('subject');
                $table->string('target_audience', 50)->default('all_learners'); // all_learners, enrolled_students, enquiries, ai_leads, custom
                $table->string('audience_filter')->nullable();
                $table->longText('message');
                $table->timestamp('scheduled_at')->nullable();
                $table->string('status', 30)->default('draft'); // draft, scheduled, sending, sent, failed
                $table->unsignedInteger('total_sent')->default(0);
                $table->unsignedInteger('success_count')->default(0);
                $table->unsignedInteger('failed_count')->default(0);
                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('scheduled_at');
            });
        }

        // 4. Communities Table
        if (!Schema::hasTable('communities')) {
            Schema::create('communities', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('type', 30)->default('group'); // group, inbox, cohort
                $table->unsignedInteger('my_class_id')->nullable();
                $table->text('description')->nullable();
                $table->string('avatar')->nullable();
                $table->boolean('is_announcement_only')->default(false);
                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('type');
                $table->index('my_class_id');
            });
        }

        // 5. Community Messages Table
        if (!Schema::hasTable('community_messages')) {
            Schema::create('community_messages', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('community_id');
                $table->unsignedInteger('sender_id');
                $table->text('message')->nullable();
                $table->string('attachment_path')->nullable();
                $table->string('attachment_type', 30)->nullable(); // image, pdf, audio, doc
                $table->boolean('is_announcement')->default(false);
                $table->timestamps();

                $table->index('community_id');
                $table->index('sender_id');
            });
        }

        // 6. Coupons Table
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->increments('id');
                $table->string('code', 50)->unique();
                $table->decimal('discount', 10, 2);
                $table->string('type', 30)->default('percentage'); // percentage, fixed
                $table->decimal('min_order_amount', 10, 2)->default(0);
                $table->decimal('max_discount_amount', 10, 2)->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->unsignedInteger('usage_limit')->nullable();
                $table->timestamp('valid_from')->nullable();
                $table->timestamp('valid_to')->nullable();
                $table->string('status', 30)->default('active'); // active, inactive, expired
                $table->timestamps();

                $table->index('code');
                $table->index('status');
            });
        }

        // 7. Add last_login_at and is_active to users table if missing
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'last_login_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('last_login_at')->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->boolean('is_active')->default(true);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('community_messages');
        Schema::dropIfExists('communities');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('email_campaigns');
        Schema::dropIfExists('ai_leads');
        Schema::dropIfExists('enquiries');

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'is_active')) {
                    $table->dropColumn('is_active');
                }
                if (Schema::hasColumn('users', 'last_login_at')) {
                    $table->dropColumn('last_login_at');
                }
            });
        }
    }
}
