<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_lead_follow_ups_table.php
public function up(): void
{
    Schema::create('lead_follow_ups', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lead_id')->constrained('leads')->onDelete('cascade');
        $table->date('follow_up_date');
        $table->enum('status', ['Attended', 'Not Attended', 'Rescheduled'])->default('Not Attended');
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_follow_ups');
    }
};
