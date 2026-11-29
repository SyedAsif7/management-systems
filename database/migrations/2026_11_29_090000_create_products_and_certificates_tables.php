<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateProductsAndCertificatesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Digital Products Catalog Table
        if (!Schema::hasTable('digital_products')) {
            Schema::create('digital_products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('type')->default('ebook'); // ebook, audio, kit, pdf, notes
                $table->string('category')->default('Islamic Studies');
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2)->default(0.00);
                $table->decimal('mrp', 10, 2)->default(0.00);
                $table->string('thumbnail')->nullable();
                $table->string('file_path')->nullable();
                $table->string('file_size')->nullable();
                $table->unsignedInteger('sales_count')->default(0);
                $table->unsignedInteger('downloads_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Digital Product Orders Table
        if (!Schema::hasTable('digital_orders')) {
            Schema::create('digital_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_no')->unique();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('digital_product_id');
                $table->string('customer_name')->nullable();
                $table->string('customer_email')->nullable();
                $table->string('customer_phone')->nullable();
                $table->decimal('amount', 10, 2)->default(0.00);
                $table->string('payment_method')->default('Razorpay');
                $table->string('payment_status')->default('completed'); // pending, completed, failed
                $table->string('delivery_status')->default('delivered'); // confirmed, delivered
                $table->string('download_token')->nullable();
                $table->unsignedInteger('download_count')->default(0);
                $table->timestamps();
            });
        }

        // 3. Test Series Table
        if (!Schema::hasTable('test_series')) {
            Schema::create('test_series', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('Islamic Studies');
                $table->text('description')->nullable();
                $table->unsignedInteger('total_tests')->default(5);
                $table->unsignedInteger('duration_minutes')->default(60);
                $table->decimal('price', 10, 2)->default(0.00);
                $table->decimal('mrp', 10, 2)->default(0.00);
                $table->string('thumbnail')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. Certificate Templates Table
        if (!Schema::hasTable('certificate_templates')) {
            Schema::create('certificate_templates', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->string('preview_img')->nullable();
                $table->boolean('is_default')->default(false);
                $table->string('border_color')->nullable();
                $table->string('bg_color')->nullable();
                $table->string('accent_color')->nullable();
                $table->timestamps();
            });

            // Seed default 5 templates (Matching Image 9)
            DB::table('certificate_templates')->insert([
                [
                    'name' => 'Elegant White',
                    'code' => 'elegant_white',
                    'preview_img' => 'assets/images/certificates/elegant_white.png',
                    'is_default' => true,
                    'border_color' => '#1A365D',
                    'bg_color' => '#FFFFFF',
                    'accent_color' => '#C9A35A',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Modern Blue',
                    'code' => 'modern_blue',
                    'preview_img' => 'assets/images/certificates/modern_blue.png',
                    'is_default' => false,
                    'border_color' => '#0F172A',
                    'bg_color' => '#1E293B',
                    'accent_color' => '#DFBA6B',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Academic Parchment',
                    'code' => 'academic_parchment',
                    'preview_img' => 'assets/images/certificates/academic_parchment.png',
                    'is_default' => false,
                    'border_color' => '#854D0E',
                    'bg_color' => '#FEFCE8',
                    'accent_color' => '#B45309',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'University Formal',
                    'code' => 'university_formal',
                    'preview_img' => 'assets/images/certificates/university_formal.png',
                    'is_default' => false,
                    'border_color' => '#063D2E',
                    'bg_color' => '#0F172A',
                    'accent_color' => '#D4AF37',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Corporate Executive',
                    'code' => 'corporate_executive',
                    'preview_img' => 'assets/images/certificates/corporate_executive.png',
                    'is_default' => false,
                    'border_color' => '#1E293B',
                    'bg_color' => '#FFFFFF',
                    'accent_color' => '#EA580C',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('certificate_templates');
        Schema::dropIfExists('test_series');
        Schema::dropIfExists('digital_orders');
        Schema::dropIfExists('digital_products');
    }
}
