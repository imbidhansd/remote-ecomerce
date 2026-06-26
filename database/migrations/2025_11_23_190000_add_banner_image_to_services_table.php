<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // nullable unsigned integer referencing uploads.id (no FK constraint to stay simple)
            $table->unsignedInteger('banner_image')->nullable()->after('policies');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('banner_image');
        });
    }
};


