<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class IncreaseStatusColumnSize extends Migration
{
    public function up()
    {
        // Update leads table
        Schema::table('leads', function (Blueprint $table) {
            // Changing to a safe size like VARCHAR(50)
            $table->string('status', 50)->change(); 
        });

        // Update follow_ups table (for contacts)
        Schema::table('follow_ups', function (Blueprint $table) {
            // Changing to a safe size like VARCHAR(50)
            $table->string('status', 50)->change();
        });

        // Update lead_follow_ups table (for leads' history)
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            // Changing to a safe size like VARCHAR(50)
            $table->string('status', 50)->change();
        });
    }

    public function down()
    {
        // Revert to a smaller size in the unlikely event of a rollback
        Schema::table('leads', function (Blueprint $table) {
            $table->string('status', 15)->change();
        });
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->string('status', 15)->change();
        });
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->string('status', 15)->change();
        });
    }
}