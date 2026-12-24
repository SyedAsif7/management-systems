<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\DigitalProduct;
use App\Models\DigitalProductPurchase;
use App\Models\SiteVisit;
use App\Services\R2StorageService;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class R2StorageAndRetentionTest extends TestCase
{
    protected $admin;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('code')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('user_type')->default('student');
            $table->string('password');
            $table->text('photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone2')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('coins_balance')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('digital_products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('product_type')->default('document');
            $table->string('product_label')->nullable();
            $table->integer('coin_price')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size')->nullable();
            $table->string('external_url')->nullable();
            $table->text('text_content')->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('digital_product_purchases', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('digital_product_id');
            $table->integer('coins_spent')->default(0);
            $table->unsignedInteger('coin_transaction_id')->nullable();
            $table->text('shipping_details')->nullable();
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_visits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('visit_date');
            $table->string('path');
            $table->string('visitor_hash');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('user_role')->default('guest');
            $table->string('device_type')->default('desktop');
            $table->string('browser')->nullable();
            $table->string('referer_host')->default('direct');
            $table->string('country_code')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Qs::clearTableCache();

        $this->admin = User::forceCreate([
            'name' => 'Admin R2',
            'email' => 'admin_r2@altaqwa.test',
            'code' => 'ADMR2',
            'username' => 'admin_r2',
            'user_type' => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $this->student = User::forceCreate([
            'name' => 'Student R2',
            'email' => 'student_r2@altaqwa.test',
            'code' => 'STUR2',
            'username' => 'student_r2',
            'user_type' => 'student',
            'phone' => '+91 9000011111',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_r2_presigned_url_and_key_extraction()
    {
        putenv('R2_ACCOUNT_ID=demoaccount123');
        putenv('R2_ACCESS_KEY_ID=testaccesskey');
        putenv('R2_SECRET_ACCESS_KEY=testsecretkey');
        putenv('R2_BUCKET=altaqwa-media');
        putenv('R2_PUBLIC_URL=https://cdn.altaqwauniversity.com');
        putenv('AWS_DEFAULT_REGION=ap-south-1');

        try {
            $r2 = new R2StorageService();
            $this->assertTrue($r2->isConfigured());

            $signed = $r2->presignedGetUrl('store_pdfs/lesson.pdf', 300, [
                'response-content-disposition' => 'inline; filename="lesson.pdf"',
            ]);
            $this->assertStringStartsWith('https://demoaccount123.r2.cloudflarestorage.com/altaqwa-media/store_pdfs/lesson.pdf?', $signed);
            $this->assertStringContainsString('X-Amz-Algorithm=AWS4-HMAC-SHA256', $signed);
            $this->assertStringContainsString('%2Fauto%2Fs3%2Faws4_request', $signed);
            $this->assertStringNotContainsString('ap-south-1', $signed);
            $this->assertStringContainsString('X-Amz-Expires=300', $signed);
            $this->assertStringContainsString('X-Amz-Signature=', $signed);

            $this->assertEquals('https://cdn.altaqwauniversity.com/profiles/a.jpg', $r2->publicAssetUrl('profiles/a.jpg'));
            $this->assertEquals('store_pdfs/lesson.pdf', $r2->extractKeyFromStoredPath('r2:store_pdfs/lesson.pdf'));
            $this->assertEquals('profiles/a.jpg', $r2->extractKeyFromStoredPath('https://cdn.altaqwauniversity.com/profiles/a.jpg'));
            $this->assertEquals('community/x.png', $r2->extractKeyFromStoredPath('/media/r2/community/x.png'));
        } finally {
            putenv('R2_ACCOUNT_ID');
            putenv('R2_ACCESS_KEY_ID');
            putenv('R2_SECRET_ACCESS_KEY');
            putenv('R2_BUCKET');
            putenv('R2_PUBLIC_URL');
            putenv('AWS_DEFAULT_REGION');
        }
    }

    public function test_store_r2_upload_download_protection_and_public_media_guard()
    {
        $mock = \Mockery::mock(R2StorageService::class)->makePartial();
        $mock->shouldReceive('isConfigured')->andReturn(true);
        $mock->shouldReceive('putUploadedFile')->andReturn(true);
        $mock->shouldReceive('publicAssetUrl')->andReturn('/media/r2/store_covers/testcover.jpg');
        $mock->shouldReceive('presignedGetUrl')->andReturn('https://r2.example.test/signed/item.pdf?X-Amz-Signature=ok');
        $this->app->instance(R2StorageService::class, $mock);

        $pdf = UploadedFile::fake()->create('tajweed-guide.pdf', 120, 'application/pdf');
        $cover = UploadedFile::fake()->image('cover.jpg', 300, 300);

        $res = $this->actingAs($this->admin)->post(route('storefront.store.upload'), [
            'name' => 'Tajweed R2 Guide',
            'product_type' => 'document',
            'coin_price' => 20,
            'pdf_file' => $pdf,
            'cover_image' => $cover,
            'is_active' => 1,
        ]);
        $res->assertRedirect();

        $product = DigitalProduct::first();
        $this->assertNotNull($product);
        $this->assertStringStartsWith('r2:store_pdfs/', $product->file_path);
        $this->assertEquals('/media/r2/store_covers/testcover.jpg', $product->image);

        // Unpurchased student cannot download paid R2 store PDF
        $this->actingAs($this->student)
            ->get(route('storefront.store.download', $product->id))
            ->assertStatus(403);

        // Direct /media/r2/store_pdfs/* must return 404 (cannot bypass coin gate)
        $this->get('/media/r2/store_pdfs/test.pdf')->assertStatus(404);

        // Public folder /media/r2/profiles/* redirects cleanly
        $this->get('/media/r2/profiles/avatar.jpg')
            ->assertRedirect('https://r2.example.test/signed/item.pdf?X-Amz-Signature=ok');

        // After unlocking product, student redirects to presigned R2 URL
        DigitalProductPurchase::create([
            'user_id' => $this->student->id,
            'digital_product_id' => $product->id,
            'coins_spent' => 20,
            'purchased_at' => now(),
        ]);

        $this->actingAs($this->student)
            ->get(route('storefront.store.download', $product->id))
            ->assertRedirect('https://r2.example.test/signed/item.pdf?X-Amz-Signature=ok');
    }

    public function test_site_visits_prune_removes_old_rows_and_keeps_recent_rows()
    {
        SiteVisit::create([
            'visit_date' => now()->subDays(220)->toDateString(),
            'path' => '/old',
            'visitor_hash' => 'old_hash',
            'created_at' => now()->subDays(220),
        ]);
        SiteVisit::create([
            'visit_date' => now()->subDays(10)->toDateString(),
            'path' => '/recent',
            'visitor_hash' => 'recent_hash',
            'created_at' => now()->subDays(10),
        ]);

        $deleted = SiteVisit::pruneOlderThan(180);
        $this->assertEquals(1, $deleted);
        $this->assertDatabaseMissing('site_visits', ['path' => '/old']);
        $this->assertDatabaseHas('site_visits', ['path' => '/recent']);
    }
}
