<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeEmailFieldNullable extends Migration
{
    public function up()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        // If your contacts table also has this issue, uncomment and change accordingly
        // Schema::table('contacts', function (Blueprint $table) {
        //     $table->string('email')->nullable()->change();
        // });
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
        // Schema::table('contacts', function (Blueprint $table) {
        //     $table->string('email')->nullable(false)->change();
        // });
    }
}