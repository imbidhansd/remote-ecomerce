<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clean up any partially-created table from a failed previous attempt
        Schema::dropIfExists('services');

        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            // Match existing users.id which is INT(10) UNSIGNED in this project
            $table->unsignedInteger('user_id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('policies')->nullable();
            $table->decimal('price_from', 10, 2)->nullable();
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
