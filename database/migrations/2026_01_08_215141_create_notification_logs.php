<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('assignment_id')->constrained('assignments');
            $table->enum('notification_type', ['2_days', '1_day']); 
            $table->boolean('is_sent')->default(false);
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'assignment_id', 'notification_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_logs');
    }
};    