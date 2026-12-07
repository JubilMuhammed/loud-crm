<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->enum('status', ['Pending', 'Completed', 'Cancelled', 'Attended', 'Not Attended', 'Rescheduled', 'Not Interested', 'Warm'])
                  ->default('Pending')
                  ->after('answers'); // Or wherever you want it
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};