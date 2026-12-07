<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->enum('status', [
                'Pending',
                'Completed',
                'Cancelled',
                'Attended',
                'Not Attended',
                'Rescheduled',
                'Not Interested'
            ])->change();
        });
    }
};
