<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('quota_premiums')) {
            Schema::table('quota_premiums', function (Blueprint $table) {
                $table->string('merchant_ref')->nullable();
                $table->unique('merchant_ref');
            });
        }
    }

    public function down(): void
    {
        Schema::table('quota_premiums', function (Blueprint $table) {
            $table->dropColumn('merchant_ref');
        });
    }
};
