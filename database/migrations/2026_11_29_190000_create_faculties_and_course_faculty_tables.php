<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFacultiesAndCourseFacultyTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('faculties')) {
            Schema::create('faculties', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('designation'); // Principal, Senior Faculty, Faculty Lead, Faculty Member
                $table->string('department');
                $table->string('credentials')->nullable();
                $table->string('experience')->nullable();
                $table->string('languages')->nullable();
                $table->string('cohort')->nullable();
                $table->string('specialization')->nullable();
                $table->text('biography')->nullable();
                $table->text('responsibilities')->nullable();
                $table->string('photo')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('course_faculty')) {
            Schema::create('course_faculty', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('course_id');
                $table->unsignedInteger('faculty_id');
                $table->string('role_title')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();

                $table->foreign('course_id')->references('id')->on('my_classes')->onDelete('cascade');
                $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');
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
        Schema::dropIfExists('course_faculty');
        Schema::dropIfExists('faculties');
    }
}
