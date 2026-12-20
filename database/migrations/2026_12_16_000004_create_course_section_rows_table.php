<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_section_rows', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_section_id')
                ->constrained('course_sections')
                ->cascadeOnDelete();

            $table->json('data')->nullable();
            $table->boolean('is_downloadable')->default(false);
            $table->boolean('is_document_submission')->default(false);
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();

            $table->index(['course_section_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_section_rows');
    }
};
