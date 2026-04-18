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
        if (Schema::hasTable('lesson_students')) {
            Schema::table('lesson_students', function (Blueprint $table) {
                $table->uuid('lesson_id')->nullable()->after('id');
                $table->foreign('lesson_id')->references('id')->on('lessons');
                
                if (Schema::hasColumn('lesson_students', 'name')) {
                    $table->string('name')->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
