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
        Schema::table('cv_documents', function (Blueprint $table) {
            // Make file-related columns nullable
            $table->string('file_path')->nullable()->change();
            $table->string('file_type')->nullable()->change();
            $table->string('original_filename')->nullable()->change();
            $table->unsignedBigInteger('file_size')->nullable()->change();
            
            // Add company column (if not already added)
            if (!Schema::hasColumn('cv_documents', 'company')) {
                $table->string('company')->nullable()->after('position_applied');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cv_documents', function (Blueprint $table) {
            // Revert nullable changes (optional - be careful with this)
            $table->string('file_path')->nullable(false)->change();
            $table->string('file_type')->nullable(false)->change();
            $table->string('original_filename')->nullable(false)->change();
            $table->unsignedBigInteger('file_size')->nullable(false)->change();
            
            // Remove company column
            if (Schema::hasColumn('cv_documents', 'company')) {
                $table->dropColumn('company');
            }
        });
    }
};