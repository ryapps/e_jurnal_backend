<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssignmentsTable extends Migration
{
    public function up()
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->boolean('is_completed')->default(false)->after('description'); // Penanda tugas selesai
            $table->unsignedDecimal('grade', 5, 2)->nullable()->after('is_completed'); // Nilai tugas
        });
    }

    public function down()
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn('is_completed');
            $table->dropColumn('grade');
        });
    }
}
