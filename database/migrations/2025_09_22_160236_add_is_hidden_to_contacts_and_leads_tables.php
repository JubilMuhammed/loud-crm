<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsHiddenToContactsAndLeadsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->boolean('is_hidden')->default(false)->after('sales_agent');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->boolean('is_hidden')->default(false)->after('sales_agent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('is_hidden');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('is_hidden');
        });
    }
}