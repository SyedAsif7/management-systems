<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('site_visits')) {
            Schema::create('site_visits', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->date('visit_date')->index();
                $table->string('path', 255)->index();
                $table->string('visitor_hash', 64)->index();
                $table->unsignedInteger('user_id')->nullable()->index();
                $table->string('user_role', 20)->default('guest')->index();
                $table->string('device_type', 20)->default('desktop')->index();
                $table->string('browser', 40)->nullable();
                $table->string('referer_host', 120)->default('direct')->index();
                $table->string('country_code', 8)->nullable()->index();
                $table->timestamp('created_at')->useCurrent()->index();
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
        Schema::dropIfExists('site_visits');
    }
}
