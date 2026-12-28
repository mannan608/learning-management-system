<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_quiz_lesson_pages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lesson_id')
                ->unique()
                ->constrained('course_module_lessons')
                ->cascadeOnDelete();

            $table->longText('content')->nullable();

            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_quiz_lesson_pages');
    }
};