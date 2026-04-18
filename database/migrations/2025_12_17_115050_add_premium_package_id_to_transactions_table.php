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
        Schema::table('transactions', function (Blueprint $table) {
            $table->uuid('premium_package_id')
                ->nullable()
                ->after('user_id');

            $table->foreign('premium_package_id')
                ->references('id')
                ->on('premium_packages')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['premium_package_id']);

            $table->unsignedBigInteger('premium_package_id')
                ->nullable()
                ->change();
        });
    }
};
