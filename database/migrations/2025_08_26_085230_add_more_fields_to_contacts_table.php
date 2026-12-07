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
    Schema::table('contacts', function (Blueprint $table) {
        $table->date('creation_date')->nullable();
        $table->string('location')->nullable();
        $table->string('contact_person')->nullable();
        $table->date('quotation_date')->nullable();
        $table->string('source')->nullable();
        $table->string('sales_agent')->nullable();
    });
}

public function down(): void
{
    Schema::table('contacts', function (Blueprint $table) {
        $table->dropColumn([
            'creation_date',
            'location',
            'contact_person',
            'quotation_date',
            'source',
            'sales_agent',
        ]);
    });
}

};
