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
        $res = $this->actingAs($this->studentRich)->get('/coin-store');

        $res->assertStatus(200);
        // Removed mobile top-right user profile toggle button
        $res->assertDontSee('data-target="#navbar-mobile"', false);
        // Removed Live Classes from sidebar & Student bottom nav
        $res->assertDontSee('Live Classes & Hub');
        $res->assertDontSee('>Live<', false);
        // Added Store & Logout in sidebar and Store in bottom nav
        $res->assertSee('sidebar-logout-form');
        $res->assertSee('Logout');
        $res->assertSee('Store');
        $res->assertSee(route('coin_store.index'), false);
    }

    public function test_admin_uploads_pdf_and_student_purchases_with_coins_and_downloads()
    {
        $fakePdf = UploadedFile::fake()->create('tajweed-guide.pdf', 128, 'application/pdf');

        $upload = $this->actingAs($this->admin)->post('/coin-store', [
            'name' => 'Complete Tajweed Guide PDF',
            'category' => 'PDF Study Pack',
            'description' => 'Self-created Tajweed PDF notes.',
            'coin_price' => 50,
            'pdf_file' => $fakePdf,
        ]);
        $upload->assertRedirect(route('coin_store.index'));

        $product = DigitalProduct::first();
        $this->assertNotNull($product);
        $this->assertEquals(50, $product->coin_price);
        $this->assertTrue(file_exists(storage_path('app/' . $product->file_path)));

        // Student without enough coins cannot buy or download
        $this->actingAs($this->studentPoor)
            ->get('/coin-store/' . $product->id . '/download')
            ->assertStatus(403);

        $poorBuy = $this->actingAs($this->studentPoor)->postJson('/coin-store/' . $product->id . '/buy');
        $poorBuy->assertStatus(422);
        $this->assertEquals(20, $this->studentPoor->fresh()->coins_balance);

        // Student with enough coins buys once for 50 Coins
        $richBuy = $this->actingAs($this->studentRich)->postJson('/coin-store/' . $product->id . '/buy');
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
        $dupBuy = $this->actingAs($this->studentRich)->postJson('/coin-store/' . $product->id . '/buy');
        $dupBuy->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'already_owned',
                'coins_balance' => 50,
            ]);

        // Download succeeds after purchase
        $dl = $this->actingAs($this->studentRich)->get('/coin-store/' . $product->id . '/download');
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

        Schema::create('digital_product_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('digital_product_id');
            $table->unsignedInteger('coins_spent')->default(0);
            $table->unsignedBigInteger('coin_transaction_id')->nullable();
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
