<?php

namespace Tests\Feature;

use App\Models\CoinTransaction;
use App\Models\DigitalProduct;
use App\Models\DigitalProductPurchase;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CoinPdfStoreAndNavTest extends TestCase
{
    protected $admin;
    protected $studentRich;
    protected $studentPoor;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'Institute Admin',
            'email' => 'admin@altaqwa.test',
            'username' => 'storeadmin',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret'),
            'coins_balance' => 0,
        ]);

        $this->studentRich = User::forceCreate([
            'name' => 'Student Rich',
            'email' => 'rich@altaqwa.test',
            'username' => 'richstudent',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'coins_balance' => 100,
        ]);

        $this->studentPoor = User::forceCreate([
            'name' => 'Student Poor',
            'email' => 'poor@altaqwa.test',
            'username' => 'poorstudent',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'coins_balance' => 20,
        ]);
    }

    protected function tearDown(): void
    {
        foreach (DigitalProduct::all() as $prod) {
            if ($prod->file_path) {
                $full = storage_path('app/' . $prod->file_path);
                if (file_exists($full)) {
                    @unlink($full);
                }
            }
        }
        parent::tearDown();
    }

    public function test_navigation_updates_remove_top_user_toggler_and_live_from_menus_and_add_store_and_logout()
    {
        $res = $this->actingAs($this->studentRich)->get('/dashboard');

        $res->assertStatus(200);
        // Removed mobile top-right user profile toggle button
        $res->assertDontSee('data-target="#navbar-mobile"', false);
        // Removed Live Classes from sidebar & Student bottom nav
        $res->assertDontSee('Live Classes & Hub');
        $res->assertDontSee('>Live<', false);
        // Added Store & Logout in sidebar and Store in bottom nav pointing to main /store
        $res->assertSee('sidebar-logout-form');
        $res->assertSee('Logout');
        $res->assertSee('Store');
        $res->assertSee(route('storefront.store'), false);
        // Header shows Academic Session pill directly instead of 3-dots toggle
        $res->assertSee('Academic Session: 2026-2027');
        $res->assertDontSee('icon-more');
    }

    public function test_admin_digital_products_studio_and_all_six_product_types()
    {
        // Admin table view (manage)
        $manage = $this->actingAs($this->admin)->get('/store');
        $manage->assertStatus(200);
        $manage->assertSee('Digital Products');
        $manage->assertSee('+ Add Digital Product');
        $manage->assertSee('Digital Product Name');
        $manage->assertSee('Product Type');
        $manage->assertSee('Sales');
        $manage->assertSee('Status');
        $manage->assertSee('Action');

        // Admin creation screen ("What would you like to create?")
        $create = $this->actingAs($this->admin)->get('/store?tab=create');
        $create->assertStatus(200);
        $create->assertSee('What would you like to create?');
        $create->assertSee('document');
        $create->assertSee('video');
        $create->assertSee('image');
        $create->assertSee('physical_goods');
        $create->assertSee('text');
        $create->assertSee('link');

        // Create a protected Text product as Unpublished, then toggle Published
        $this->actingAs($this->admin)->post('/store', [
            'name' => 'Secret Tajweed Notes',
            'product_type' => 'text',
            'category' => 'Code, Keys & Notes',
            'product_label' => 'Coin Exclusive',
            'text_content' => 'Makharij Master Key 2026',
            'coin_price' => 30,
            'is_active' => 0,
        ])->assertRedirect(route('storefront.store', ['tab' => 'manage']));

        $textProduct = DigitalProduct::where('name', 'Secret Tajweed Notes')->first();
        $this->assertNotNull($textProduct);
        $this->assertEquals('text', $textProduct->product_type);
        $this->assertFalse((bool) $textProduct->is_active);

        // Toggle Unpublished -> Published
        $this->actingAs($this->admin)
            ->patch('/store/' . $textProduct->id . '/toggle-status')
            ->assertRedirect(route('storefront.store', ['tab' => 'manage']));
        $this->assertTrue((bool) $textProduct->fresh()->is_active);

        // Student filters by type=text and unlocks with Coins
        $filtered = $this->actingAs($this->studentRich)->get('/store?type=text');
        $filtered->assertStatus(200);
        $filtered->assertSee('Secret Tajweed Notes');

        $buy = $this->actingAs($this->studentRich)->postJson('/store/' . $textProduct->id . '/buy');
        $buy->assertStatus(200)->assertJson(['success' => true, 'coins_balance' => 70]);
    }

    public function test_admin_uploads_pdf_on_main_store_and_student_purchases_with_coins_and_downloads()
    {
        $fakePdf = UploadedFile::fake()->create('tajweed-guide.pdf', 128, 'application/pdf');

        $upload = $this->actingAs($this->admin)->post('/store', [
            'name' => 'Complete Tajweed Guide PDF',
            'product_type' => 'document',
            'category' => 'PDF Study Pack',
            'description' => 'Self-created Tajweed PDF notes.',
            'coin_price' => 50,
            'pdf_file' => $fakePdf,
        ]);
        $upload->assertRedirect(route('storefront.store', ['tab' => 'manage']));

        $product = DigitalProduct::first();
        $this->assertNotNull($product);
        $this->assertEquals(50, $product->coin_price);
        $this->assertTrue(file_exists(storage_path('app/' . $product->file_path)));

        $storePage = $this->actingAs($this->studentRich)->get('/store');
        $storePage->assertStatus(200);
        $storePage->assertSee('Complete Tajweed Guide PDF');
        $storePage->assertSee('50 Coins');

        // Student without enough coins cannot buy or download
        $this->actingAs($this->studentPoor)
            ->get('/store/' . $product->id . '/download')
            ->assertStatus(403);

        $poorBuy = $this->actingAs($this->studentPoor)->postJson('/store/' . $product->id . '/buy');
        $poorBuy->assertStatus(422);
        $this->assertEquals(20, $this->studentPoor->fresh()->coins_balance);

        // Student with enough coins buys once for 50 Coins
        $richBuy = $this->actingAs($this->studentRich)->postJson('/store/' . $product->id . '/buy');
        $richBuy->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'purchased',
                'coins_balance' => 50,
            ]);

        $this->assertEquals(50, $this->studentRich->fresh()->coins_balance);
        $this->assertEquals(1, DigitalProductPurchase::where('user_id', $this->studentRich->id)->count());
        $this->assertEquals(1, CoinTransaction::where('user_id', $this->studentRich->id)->where('type', 'redeem')->count());

        // Duplicate purchase does not deduct coins a second time
        $dupBuy = $this->actingAs($this->studentRich)->postJson('/store/' . $product->id . '/buy');
        $dupBuy->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'already_owned',
                'coins_balance' => 50,
            ]);

        // Download succeeds after purchase
        $dl = $this->actingAs($this->studentRich)->get('/store/' . $product->id . '/download');
        $dl->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $dl->headers->get('content-type'));
    }

    protected function createSchema()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('user_type')->default('student');
            $table->string('password');
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('coins_balance')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('section_id');
            $table->string('title');
            $table->date('session_date');
            $table->string('start_time')->nullable();
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });

        Schema::create('hifz_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->date('date');
            $table->string('sabaq_surah_ayah')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('student_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->unsignedInteger('section_id')->nullable();
            $table->timestamps();
        });

        Schema::create('digital_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->default('PDF Study Pack');
            $table->string('product_type', 40)->default('document');
            $table->string('product_label', 60)->nullable();
            $table->unsignedInteger('coin_price')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('external_url', 500)->nullable();
            $table->text('text_content')->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('digital_product_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('digital_product_id');
            $table->unsignedInteger('coins_spent')->default(0);
            $table->unsignedBigInteger('coin_transaction_id')->nullable();
            $table->text('shipping_details')->nullable();
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount');
            $table->string('type')->default('earn');
            $table->string('source');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['type' => 'system_name', 'description' => 'AL-TAQWA Institute'],
            ['type' => 'current_session', 'description' => '2026-2027'],
        ]);
    }
}
