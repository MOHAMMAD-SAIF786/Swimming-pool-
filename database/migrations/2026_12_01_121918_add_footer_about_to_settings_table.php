<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = Schema::hasTable('settings') ? 'settings' : 'site_settings';

        if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'footer_about')) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->text('footer_about')->nullable()->after('address');
            });
        }
    }

    public function down(): void
    {
        $tableName = Schema::hasTable('settings') ? 'settings' : 'site_settings';

        if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'footer_about')) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('footer_about');
            });
        }
    }
};