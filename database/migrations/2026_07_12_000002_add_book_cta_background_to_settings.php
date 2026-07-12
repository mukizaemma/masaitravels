<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && ! Schema::hasColumn('settings', 'book_cta_background_image')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('book_cta_background_image')->nullable()->after('why_trust_background_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'book_cta_background_image')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('book_cta_background_image');
            });
        }
    }
};
