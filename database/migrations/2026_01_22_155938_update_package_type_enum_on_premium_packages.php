<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('premium_packages', function (Blueprint $table) {
            $table->enum('package_type', ['private', 'school', 'student'])
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
    }
};
