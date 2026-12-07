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
    Schema::table('follow_ups', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->after('contact_id')->constrained()->onDelete('cascade');
        $table->enum('status', ['Attended', 'Not Attended', 'Rescheduled'])->default('Not Attended')->after('follow_up_date');
    });
}

public function down(): void
{
    Schema::table('follow_ups', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn(['user_id', 'status']);
    });
}

};
