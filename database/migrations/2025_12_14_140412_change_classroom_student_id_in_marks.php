<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('marks') && Schema::hasColumn('marks', 'classroom_student_id')) {
            Schema::table('marks', function (Blueprint $table) {
                if (Schema::hasColumn('marks', 'classroom_student_id')) {
                    $table->unsignedBigInteger('classroom_student_id')->nullable()->change();
                }
            });
        }
    }

    public function down(): void
    {
    }
};
