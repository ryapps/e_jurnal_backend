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
        if (Schema::hasTable('student_assignment_links')) {
            Schema::table('student_assignment_links', function (Blueprint $table) {
                $table->string('preview_title')->nullable()->after('link');
                $table->text('preview_image')->nullable()->after('preview_title');
                $table->text('preview_description')->nullable()->after('preview_image');
                $table->timestamp('preview_fetched_at')->nullable()->after('preview_description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_assignment_links', function (Blueprint $table) {
            //
        });
    }
};
