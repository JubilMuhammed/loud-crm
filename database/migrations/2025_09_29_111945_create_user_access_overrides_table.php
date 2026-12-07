<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAccessOverridesTable extends Migration
{
    public function up()
    {
        Schema::create('user_access_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('can_view_leads')->default(1);
            $table->boolean('can_view_contacts')->default(1);
            $table->timestamps();
            
            // Ensures only one override record exists per user
            $table->unique('user_id'); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_access_overrides');
    }
}