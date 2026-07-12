<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('page_headers')) {
            return;
        }

        Schema::create('page_headers', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 64)->unique();
            $table->string('label')->nullable();
            $table->string('eyebrow')->nullable();
            $table->string('title')->nullable();
            $table->string('caption', 500)->nullable();
            $table->string('image')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_headers');
    }
};
