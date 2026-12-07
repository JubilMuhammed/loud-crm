<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Update follow_ups table (for contacts)
        Schema::table('follow_ups', function (Blueprint $table) {
            // Change the status column enum to include new values
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold',
                'Quotation Sent',
                'Order Received'
            ])->change();
        });

        // Update lead_follow_ups table (for leads)
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold',
                'Quotation Sent',
                'Order Received'
            ])->change();
        });

        // Update leads table status column
        Schema::table('leads', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold',
                'Quotation Sent',
                'Order Received'
            ])->change();
        });
    }

    public function down()
    {
        // Revert back to original enum values
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold'
            ])->change();
        });

        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold'
            ])->change();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested',
                'Warm',
                'Hot',
                'Cold'
            ])->change();
        });
    }
};