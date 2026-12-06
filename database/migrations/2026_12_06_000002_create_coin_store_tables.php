<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoinStoreTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('digital_products')) {
            Schema::create('digital_products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->nullable()->index();
                $table->text('description')->nullable();
                $table->string('category')->default('PDF Study Pack');
                $table->unsignedInteger('coin_price')->default(0);
                $table->decimal('price', 10, 2)->default(0);
                $table->string('file_path')->nullable();
                $table->string('file_name')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->string('image')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        } else {
            Schema::table('digital_products', function (Blueprint $table) {
                if (!Schema::hasColumn('digital_products', 'coin_price')) {
                    $table->unsignedInteger('coin_price')->default(0);
                }
                if (!Schema::hasColumn('digital_products', 'category')) {
                    $table->string('category')->default('PDF Study Pack');
                }
                if (!Schema::hasColumn('digital_products', 'file_path')) {
                    $table->string('file_path')->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'file_name')) {
                    $table->string('file_name')->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'file_size')) {
                    $table->unsignedBigInteger('file_size')->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
            });
        }

        if (!Schema::hasTable('digital_product_purchases')) {
            Schema::create('digital_product_purchases', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('digital_product_id')->index();
                $table->unsignedInteger('coins_spent')->default(0);
                $table->unsignedBigInteger('coin_transaction_id')->nullable();
                $table->timestamp('purchased_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'digital_product_id'], 'uniq_user_digital_product');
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
        Schema::dropIfExists('digital_product_purchases');
        Schema::dropIfExists('digital_products');
    }
}
