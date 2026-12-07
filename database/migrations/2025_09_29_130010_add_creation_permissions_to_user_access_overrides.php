<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreationPermissionsToUserAccessOverrides extends Migration
{
    public function up()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->boolean('can_add_contact')->default(1)->after('can_view_contacts');
            $table->boolean('can_import_contact')->default(1)->after('can_add_contact');
            $table->boolean('can_add_lead')->default(1)->after('can_import_contact');
            $table->boolean('can_import_lead')->default(1)->after('can_add_lead');
        });
    }

    public function down()
    {
        Schema::table('user_access_overrides', function (Blueprint $table) {
            $table->dropColumn(['can_add_contact', 'can_import_contact', 'can_add_lead', 'can_import_lead']);
        });
    }
}