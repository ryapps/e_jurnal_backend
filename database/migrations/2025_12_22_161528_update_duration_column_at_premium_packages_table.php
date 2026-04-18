<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\DateTypeEnum;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if(Schema::hasTable('premium_packages')){
            Schema::table('premium_packages', function (Blueprint $table) {
                $table->dropColumn('duration');
                $table->integer('duration_value')->after('price');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('premium_packages', function (Blueprint $table) {
            $table->dropColumn('duration_value');
            $table->string('duration')->after('price');
        });
    }
};
