<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPackageAmountIdToPopupSystemsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('popup_systems', 'package_amount_id')) {
            Schema::table('popup_systems', function (Blueprint $table) {
                $table->foreignId('package_amount_id')
                    ->nullable()
                    ->constrained('package_amounts')
                    ->nullOnDelete();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('popup_systems', 'package_amount_id')) {
            Schema::table('popup_systems', function (Blueprint $table) {
                $table->dropForeign(['package_amount_id']);
                $table->dropColumn('package_amount_id');
            });
        }
    }
}
