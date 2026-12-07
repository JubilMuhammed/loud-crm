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
        // Update status from 'Registered' to 'Customer' in follow_ups table
        \DB::table('follow_ups')
            ->where('status', 'Registered')
            ->update(['status' => 'Customer']);

        // Update status from 'Registered' to 'Customer' in lead_follow_ups table
        \DB::table('lead_follow_ups')
            ->where('status', 'Registered')
            ->update(['status' => 'Customer']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse: Update status from 'Customer' back to 'Registered' in follow_ups table
        \DB::table('follow_ups')
            ->where('status', 'Customer')
            ->update(['status' => 'Registered']);

        // Reverse: Update status from 'Customer' back to 'Registered' in lead_follow_ups table
        \DB::table('lead_follow_ups')
            ->where('status', 'Customer')
            ->update(['status' => 'Registered']);
    }
};
