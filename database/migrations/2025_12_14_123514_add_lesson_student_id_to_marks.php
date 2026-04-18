<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('marks')) {
            Schema::table('marks', function (Blueprint $table) {
                $table->uuid('lesson_student_id')->nullable()->after('id');
                $table->foreign('lesson_student_id')->references('id')->on('lesson_students');
            });
        }
    }

    public function down(): void
    {
    }
};
