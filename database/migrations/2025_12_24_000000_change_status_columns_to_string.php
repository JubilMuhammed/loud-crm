<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw statements to safely alter enum columns to varchar in MySQL.
        // Adjust for other DB engines if necessary.
        if (Schema::hasTable('leads') && Schema::hasColumn('leads', 'status')) {
            DB::statement("ALTER TABLE `leads` MODIFY `status` VARCHAR(50) NULL");
        }

        if (Schema::hasTable('follow_ups') && Schema::hasColumn('follow_ups', 'status')) {
            DB::statement("ALTER TABLE `follow_ups` MODIFY `status` VARCHAR(50) NULL");
        }

        if (Schema::hasTable('lead_follow_ups') && Schema::hasColumn('lead_follow_ups', 'status')) {
            DB::statement("ALTER TABLE `lead_follow_ups` MODIFY `status` VARCHAR(50) NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting to enum is non-trivial because earlier enums varied; we keep a safe fallback.
        // Developer should craft a reverse migration if they want strict enum values again.
    }
};
