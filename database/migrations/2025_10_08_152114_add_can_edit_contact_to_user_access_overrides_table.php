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
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('user_access_overrides', 'can_edit_contact')) {
                $table->boolean('can_edit_contact')->default(1)->after('can_view_contacts');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->dropColumn('can_edit_contact');
        });
    }
};