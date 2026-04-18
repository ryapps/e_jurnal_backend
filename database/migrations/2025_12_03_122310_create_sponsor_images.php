<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('sponsor_images')) {
            Schema::create('sponsor_images', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('sponsor_id');
                $table->foreign('sponsor_id')->references('id')->on('sponsors');
                $table->string('image')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsor_images');
    }
};
