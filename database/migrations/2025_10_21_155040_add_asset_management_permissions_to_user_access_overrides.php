<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->boolean('can_transfer_assets')->default(true)->after('can_download_cvs');
            $table->boolean('can_divide_assets')->default(true)->after('can_transfer_assets');
        });
    }

    public function down()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->dropColumn(['can_transfer_assets', 'can_divide_assets']);
        });
    }
};