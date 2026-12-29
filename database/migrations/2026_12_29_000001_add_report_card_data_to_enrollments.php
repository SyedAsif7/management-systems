<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReportCardDataToEnrollments extends Migration
{
    public function up()
    {
        if (Schema::hasTable('enrollments') && !Schema::hasColumn('enrollments', 'report_card_data')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->text('report_card_data')->nullable()->after('marksheet_marks');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('enrollments') && Schema::hasColumn('enrollments', 'report_card_data')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->dropColumn('report_card_data');
            });
        }
    }
}
