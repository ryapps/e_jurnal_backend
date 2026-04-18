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
        if (!Schema::hasTable('news')) {

            Schema::create('news', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('category_id')->nullable();
                $table->foreign('category_id')->references('id')->on('categories');
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('thumbnail')->nullable();
                $table->string('hashtags')->nullable();
                $table->longText('content')->nullable();
                $table->boolean('is_published')->default(true);
                $table->unsignedBigInteger('views')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });

        } else {
            Schema::table('news', function (Blueprint $table) {

                if (!Schema::hasColumn('news', 'category_id')) {
                    $table->uuid('category_id')->nullable();
                }

                if (!Schema::hasColumn('news', 'title')) {
                    $table->string('title');
                }

                if (!Schema::hasColumn('news', 'slug')) {
                    $table->string('slug')->unique();
                }

                if (!Schema::hasColumn('news', 'thumbnail')) {
                    $table->string('thumbnail')->nullable();
                }

                if (!Schema::hasColumn('news', 'hashtags')) {
                    $table->string('hashtags')->nullable();
                }

                if (!Schema::hasColumn('news', 'content')) {
                    $table->longText('content')->nullable();
                }

                if (!Schema::hasColumn('news', 'is_published')) {
                    $table->boolean('is_published')->default(true);
                }

                if (!Schema::hasColumn('news', 'views')) {
                    $table->unsignedBigInteger('views')->default(0);
                }

                if (!Schema::hasColumn('news', 'deleted_at')) {
                    $table->softDeletes();
                }

                if (!Schema::hasColumn('news', 'created_at')) {
                    $table->timestamps();
                }

                try {
                    $table->foreign('category_id')
                        ->references('id')
                        ->on('categories');
                } catch (\Throwable $e) {
                    \Log::warning('Foreign key category_id pada tabel news tidak ditambahkan: ' . $e->getMessage());
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
