<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ExpandDigitalProductsAllTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('digital_products')) {
            Schema::table('digital_products', function (Blueprint $table) {
                if (!Schema::hasColumn('digital_products', 'product_type')) {
                    $table->string('product_type', 40)->default('document');
                }
                if (!Schema::hasColumn('digital_products', 'product_label')) {
                    $table->string('product_label', 60)->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'external_url')) {
                    $table->string('external_url', 500)->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'text_content')) {
                    $table->text('text_content')->nullable();
                }
                if (!Schema::hasColumn('digital_products', 'stock_quantity')) {
                    $table->integer('stock_quantity')->nullable();
                }
            });
        }

        if (Schema::hasTable('digital_product_purchases')) {
            Schema::table('digital_product_purchases', function (Blueprint $table) {
                if (!Schema::hasColumn('digital_product_purchases', 'shipping_details')) {
                    $table->text('shipping_details')->nullable();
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
        if (Schema::hasTable('digital_products')) {
            Schema::table('digital_products', function (Blueprint $table) {
                foreach (['product_type', 'product_label', 'external_url', 'text_content', 'stock_quantity'] as $col) {
                    if (Schema::hasColumn('digital_products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('digital_product_purchases')) {
            Schema::table('digital_product_purchases', function (Blueprint $table) {
                if (Schema::hasColumn('digital_product_purchases', 'shipping_details')) {
                    $table->dropColumn('shipping_details');
                }
            });
        }
    }
}
