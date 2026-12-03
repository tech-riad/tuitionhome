<?php

namespace Tests\Feature;

use App\Models\DeskNumber;
use App\Models\EmployeeAllowedIp;
use App\Models\EmployeeLoginSecuritySetting;
use App\Models\User;
use App\Services\AdnSmsService;
use App\Services\EmployeeLoginSecurity;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class EmployeeLoginSecurityTest extends TestCase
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

        Schema::create('desk_numbers', function (Blueprint $table) {
            $table->id();
            $table->text('user_agent');
            $table->string('desk_number');
            $table->timestamps();
        });

        Schema::create('employee_login_security_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('user_agent_enabled')->default(true);
            $table->boolean('ip_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('employee_allowed_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('sms_otp')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function test_user_agent_check_is_enabled_by_default()
    {
        $desk = new DeskNumber();
        $desk->desk_number = '1';
        $desk->user_agent = 'approved-agent';
        $desk->save();
        $security = app(EmployeeLoginSecurity::class);

        $this->assertTrue($security->allows('approved-agent', '192.0.2.1'));
        $this->assertFalse($security->allows('other-agent', '192.0.2.1'));
    }

    public function test_ip_only_security_uses_the_allowed_ip_list()
    {
        EmployeeLoginSecuritySetting::create([
            'user_agent_enabled' => false,
            'ip_enabled' => true,
        ]);
        EmployeeAllowedIp::create(['ip_address' => '198.51.100.22']);
        $security = app(EmployeeLoginSecurity::class);

        $this->assertTrue($security->allows('any-agent', '198.51.100.22'));
        $this->assertFalse($security->allows('any-agent', '198.51.100.23'));
    }

    public function test_both_enabled_checks_must_pass_and_both_disabled_checks_are_skipped()
    {
        $desk = new DeskNumber();
        $desk->desk_number = '1';
        $desk->user_agent = 'approved-agent';
        $desk->save();
        EmployeeAllowedIp::create(['ip_address' => '198.51.100.22']);
        EmployeeLoginSecuritySetting::create([
            'user_agent_enabled' => true,
            'ip_enabled' => true,
        ]);
        $security = app(EmployeeLoginSecurity::class);

        $this->assertTrue($security->allows('approved-agent', '198.51.100.22'));
        $this->assertFalse($security->allows('other-agent', '198.51.100.22'));
        $this->assertFalse($security->allows('approved-agent', '198.51.100.23'));

        EmployeeLoginSecuritySetting::first()->update([
            'user_agent_enabled' => false,
            'ip_enabled' => false,
        ]);

        $this->assertTrue($security->allows('other-agent', '198.51.100.23'));
    }

    public function test_ipv6_addresses_are_compared_without_case_or_compression_differences()
    {
        EmployeeLoginSecuritySetting::create([
            'user_agent_enabled' => false,
            'ip_enabled' => true,
        ]);
        EmployeeAllowedIp::create(['ip_address' => '2001:db8::1']);

        $this->assertTrue(app(EmployeeLoginSecurity::class)->allows('any-agent', '2001:0DB8:0:0:0:0:0:1'));
    }

    public function test_super_admin_still_uses_the_existing_otp_flow_without_security_checks()
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('secret123'),
        ]);
        $admin->role_id = 1;
        $admin->phone = '8801700000000';
        $admin->save();

        $security = Mockery::mock(EmployeeLoginSecurity::class);
        $security->shouldNotReceive('allows');
        $this->app->instance(EmployeeLoginSecurity::class, $security);

        $sms = Mockery::mock(AdnSmsService::class);
        $sms->shouldReceive('sendOtp')->once()->andReturn(['status' => true]);
        $this->app->instance(AdnSmsService::class, $sms);

        $this->post(route('check.login'), [
            'email' => 'admin@example.test',
            'password' => 'secret123',
        ])->assertRedirect(route('employee.otp'));
    }
}
