<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMarksheetToggleAndParentName extends Migration
{
    public function up()
    {
        if (Schema::hasTable('my_classes') && !Schema::hasColumn('my_classes', 'has_marksheet')) {
            Schema::table('my_classes', function (Blueprint $table) {
                $table->boolean('has_marksheet')->default(false)->after('is_published');
            });
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'parent_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('parent_name', 150)->nullable()->after('name');
            });
        }

        if (Schema::hasTable('enrollments')) {
            Schema::table('enrollments', function (Blueprint $table) {
                if (!Schema::hasColumn('enrollments', 'marksheet_marks')) {
                    $table->text('marksheet_marks')->nullable()->after('status');
                }
                if (!Schema::hasColumn('enrollments', 'completed_at')) {
                    $table->timestamp('completed_at')->nullable()->after('valid_until');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('my_classes') && Schema::hasColumn('my_classes', 'has_marksheet')) {
            Schema::table('my_classes', function (Blueprint $table) {
                $table->dropColumn('has_marksheet');
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'parent_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('parent_name');
            });
        }

        if (Schema::hasTable('enrollments')) {
            Schema::table('enrollments', function (Blueprint $table) {
                if (Schema::hasColumn('enrollments', 'marksheet_marks')) {
                    $table->dropColumn('marksheet_marks');
                }
            });
        }
    }
}
