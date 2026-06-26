<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && ! Schema::hasColumn('settings', 'site_theme')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('site_theme', 16)->default('dark')->after('quote');
            });
        }

        if (Schema::hasTable('cars') && ! Schema::hasColumn('cars', 'total_units')) {
            Schema::table('cars', function (Blueprint $table) {
                $table->unsignedSmallInteger('total_units')->default(1)->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'site_theme')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('site_theme');
            });
        }

        if (Schema::hasTable('cars') && Schema::hasColumn('cars', 'total_units')) {
            Schema::table('cars', function (Blueprint $table) {
                $table->dropColumn('total_units');
            });
        }
    }
};
