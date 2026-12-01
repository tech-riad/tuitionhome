<?php

namespace Tests\Feature;

use App\Http\Controllers\Frontend\Api\Tutor\MembershipController;
use App\Models\Tutor;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TutorPackageSubscriptionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.prefix' => '',
        ]);
        DB::purge('sqlite');

        Schema::create('tutors', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_premium_pro')->default(false);
            $table->boolean('is_premium_advance')->default(false);
            $table->timestamp('premium_date')->nullable();
            $table->timestamp('premium_expire')->nullable();
            $table->boolean('is_boost')->default(false);
            $table->string('boost_package')->nullable();
            $table->date('boost_date')->nullable();
            $table->timestamp('boost_expire')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verify_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutor_id');
            $table->unsignedBigInteger('package_id')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('status');
            $table->string('invoice_type')->nullable();
            $table->string('package_name')->nullable();
            $table->string('package_duration')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method')->nullable();
            $table->timestamps();
        });

        Schema::create('package_amounts', function (Blueprint $table) {
            $table->id();
            $table->string('package_name');
            $table->string('type')->nullable();
            $table->string('duration')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('sms_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutor_id');
            $table->string('available_sms')->default(0);
            $table->string('paid_sms')->default(0);
            $table->string('unpaid_sms')->default(0);
            $table->timestamps();
        });
    }

    public function test_returns_paid_package_history_and_current_service_status_for_authenticated_tutor()
    {
        DB::table('tutors')->insert([
            'id' => 72,
            'is_premium_pro' => 1,
            'premium_date' => now()->subDay(),
            'premium_expire' => now()->addMonth(),
            'is_boost' => 1,
            'boost_package' => '3',
            'boost_date' => today(),
            'boost_expire' => now()->addMonth(),
            'is_verified' => 1,
            'verify_date' => now()->subDay(),
        ]);
        DB::table('package_amounts')->insert([
            [
                'id' => 15,
                'package_name' => 'pro',
                'type' => 'premium',
                'duration' => '3',
                'amount' => 1200,
            ],
            [
                'id' => 16,
                'package_name' => 'sms',
                'type' => 'sms',
                'duration' => null,
                'amount' => 500,
            ],
            [
                'id' => 17,
                'package_name' => 'pro_boost',
                'type' => 'boost',
                'duration' => '3',
                'amount' => 700,
            ],
            [
                'id' => 18,
                'package_name' => 'verify',
                'type' => 'profile_verify',
                'duration' => null,
                'amount' => 200,
            ],
        ]);
        DB::table('invoices')->insert([
            [
                'id' => 31,
                'tutor_id' => 72,
                'package_id' => 15,
                'invoice_number' => 'PR-TEST-1',
                'status' => 'paid',
                'invoice_type' => 'premium',
                'package_name' => 'pro',
                'package_duration' => '3',
                'amount' => 1200,
                'currency' => 'BDT',
                'paid_at' => now(),
            ],
            [
                'id' => 32,
                'tutor_id' => 72,
                'package_id' => 16,
                'invoice_number' => 'SMS-TEST-1',
                'status' => 'paid',
                'invoice_type' => 'sms',
                'package_name' => 'sms',
                'package_duration' => null,
                'amount' => 500,
                'currency' => 'BDT',
                'paid_at' => now(),
            ],
            [
                'id' => 33,
                'tutor_id' => 72,
                'package_id' => 17,
                'invoice_number' => 'BS-TEST-1',
                'status' => 'paid',
                'invoice_type' => 'boost',
                'package_name' => 'pro_boost',
                'package_duration' => '3',
                'amount' => 700,
                'currency' => 'BDT',
                'paid_at' => now(),
            ],
            [
                'id' => 34,
                'tutor_id' => 72,
                'package_id' => 18,
                'invoice_number' => 'VR-TEST-1',
                'status' => 'paid',
                'invoice_type' => 'profile_verify',
                'package_name' => 'verify',
                'package_duration' => null,
                'amount' => 200,
                'currency' => 'BDT',
                'paid_at' => now(),
            ],
        ]);
        DB::table('sms_balances')->insert([
            'tutor_id' => 72,
            'available_sms' => 24,
            'paid_sms' => 20,
            'unpaid_sms' => 4,
        ]);

        Auth::guard('t-api')->setUser(Tutor::findOrFail(72));

        $response = app(MembershipController::class)->getPackageSubscriptions();
        $data = $response->getData(true);

        $this->assertTrue($data['success']);
        $this->assertSame(72, $data['tutor_id']);
        $services = collect($data['services'])->keyBy('service');
        $this->assertTrue($services['premium']['active']);
        $this->assertSame('pro', $services['premium']['package_name']);
        $this->assertSame(15, $services['premium']['package_id']);
        $this->assertTrue($services['boost']['active']);
        $this->assertSame(17, $services['boost']['package_id']);
        $this->assertTrue($services['profile_verification']['active']);
        $this->assertSame(18, $services['profile_verification']['package_id']);
        $this->assertSame(24, $services['sms']['available_sms']);
        $this->assertSame(16, $services['sms']['package_id']);
        $this->assertArrayNotHasKey('purchases', $data);
    }

    public function test_expired_services_and_unpaid_invoices_are_not_reported_as_active_purchases()
    {
        DB::table('tutors')->insert([
            'id' => 73,
            'is_premium' => 1,
            'premium_date' => now()->subMonths(3),
            'premium_expire' => now()->subDay(),
            'is_boost' => 1,
            'boost_package' => '1',
            'boost_date' => today()->subMonth(),
            'boost_expire' => now()->subDay(),
        ]);
        DB::table('invoices')->insert([
            'tutor_id' => 73,
            'package_id' => 20,
            'invoice_number' => 'PR-PENDING-1',
            'status' => 'pending',
            'invoice_type' => 'premium',
        ]);

        Auth::guard('t-api')->setUser(Tutor::findOrFail(73));

        $response = app(MembershipController::class)->getPackageSubscriptions();
        $data = $response->getData(true);

        $services = collect($data['services'])->keyBy('service');
        $this->assertFalse($services['premium']['active']);
        $this->assertFalse($services['boost']['active']);
        $this->assertNull($services['premium']['package_id']);
        $this->assertSame(0, $services['sms']['available_sms']);
        $this->assertNull($services['sms']['package_id']);
    }
}
