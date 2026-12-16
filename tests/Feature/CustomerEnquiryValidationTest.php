<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CustomerEnquiryValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Schema::dropIfExists('enquiries');
        Schema::create('enquiries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamps();
        });
    }

    public function test_enquiry_submit_rejects_invalid_email_and_phone()
    {
        $res = $this->postJson('/api/enquiry/submit', [
            'name' => 'Tester',
            'email' => '34gfr4ed@rr5y.vv',
            'phone' => '12343234345434',
            'message' => 'Batch Timings & Schedule Inquiry',
        ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_enquiry_submit_rejects_alphabetic_phone_and_spoofed_email()
    {
        $res = $this->postJson('/api/enquiry/submit', [
            'name' => 'Tester',
            'email' => 'testing@gmail.yt.he',
            'phone' => '34567823tghtfv',
            'message' => 'Course Inquiry',
        ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_enquiry_submit_persists_valid_submission()
    {
        $res = $this->postJson('/api/enquiry/submit', [
            'name' => 'Zaid Ahmed',
            'email' => 'zaid.ahmed@gmail.com',
            'phone' => '+91 90769 99639',
            'message' => 'Interested in Diploma in Arabic Language',
        ]);

        $res->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Zaid Ahmed',
            'email' => 'zaid.ahmed@gmail.com',
            'phone' => '+91 90769 99639',
            'status' => 'new',
        ]);
    }
}
