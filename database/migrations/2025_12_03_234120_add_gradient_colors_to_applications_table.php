<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('color_gradient_start')->nullable()->after('button_link');
            $table->string('color_gradient_end')->nullable()->after('color_gradient_start');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'color_gradient_start',
                'color_gradient_end',
            ]);
        });
    }
};
