<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('image')->nullable()->after('alt_phone');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->string('image')->nullable()->after('alt_phone');
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};