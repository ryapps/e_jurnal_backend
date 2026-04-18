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
        Schema::create('landing_page_apps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('lead_in_text')->nullable();
            $table->uuid('application_id');
            $table->foreign('application_id')->references('id')->on('applications');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_page_apps');
    }
};
