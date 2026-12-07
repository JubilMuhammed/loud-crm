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
        Schema::table('leads', function (Blueprint $table) {
            $table->date('creation_date')->nullable()->after('answers');
            $table->date('quotation_date')->nullable()->after('creation_date');
            $table->string('contact_person')->nullable()->after('quotation_date');
            $table->string('source')->nullable()->after('contact_person');
            $table->string('sales_agent')->nullable()->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'creation_date',
                'quotation_date',
                'contact_person',
                'source',
                'sales_agent',
            ]);
        });
    }
};
