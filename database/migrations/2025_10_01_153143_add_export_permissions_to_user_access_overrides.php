<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportPermissionsToUserAccessOverrides extends Migration
{
    public function up()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->boolean('can_export_contact')->default(1)->after('can_import_contact');
            $table->boolean('can_export_lead')->default(1)->after('can_export_contact');
        });
    }

    public function down()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->dropColumn(['can_export_contact', 'can_export_lead']);
        });
    }
}