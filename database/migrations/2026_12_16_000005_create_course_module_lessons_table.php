<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_module_lessons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('module_id')
                ->constrained('course_modules')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug');
            $table->enum('type', ['lesson', 'quiz', 'assignment'])->default('lesson');

            $table->longText('content')->nullable();
            $table->text('summary')->nullable();
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->unsignedTinyInteger('pass_mark')->nullable();

            $table->boolean('status')->default(true);
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['module_id', 'slug']);
            $table->index(['module_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_module_lessons');
    }
};
