<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // ⭐ Seed initial values right in the migration ⭐
        // This is necessary to prevent null errors later
        DB::table('settings')->insert([
            ['key' => 'access_leads', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'access_contacts', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
}