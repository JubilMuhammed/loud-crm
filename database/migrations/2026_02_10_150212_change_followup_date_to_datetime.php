<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change follow_up_date from date to datetime in follow_ups table
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->dateTime('follow_up_date')->change();
        });
        
        // Change follow_up_date from date to datetime in lead_follow_ups table
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->dateTime('follow_up_date')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to date type in follow_ups table
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->date('follow_up_date')->change();
        });
        
        // Revert back to date type in lead_follow_ups table
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->date('follow_up_date')->change();
        });
    }
};
