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
        Schema::table('user_access_overrides', function (Blueprint $table) {
            // Add the new permission column
            // We use after('can_edit_contact') for logical grouping in the database
            $table->boolean('can_edit_lead')->default(true)->after('can_edit_contact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            // Drop the column if the migration is rolled back
            $table->dropColumn('can_edit_lead');
        });
    }
};