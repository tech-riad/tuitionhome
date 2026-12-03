<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeLoginSecurityTables extends Migration
{
    public function up()
    {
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
    }

    public function down()
    {
        Schema::dropIfExists('employee_allowed_ips');
        Schema::dropIfExists('employee_login_security_settings');
    }
}
