<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sections')) {
            Schema::table('sections', function (Blueprint $table) {
                $table->dropUnique('sections_name_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->unique('name');
        });
    }
};
