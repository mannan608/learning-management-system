<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('course_module_id')->nullable()->constrained('course_modules')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('course_module_lessons')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->decimal('passing_score', 5, 2)->default(70);
            $table->unsignedSmallInteger('max_attempts')->nullable();
            $table->unsignedSmallInteger('time_limit_minutes')->nullable();

            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');

            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('show_correct_answers')->default(true);
            $table->boolean('show_explanation')->default(true);

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // A lesson may host at most one *active* quiz. Enforcing this at the
            // database level would conflict with soft deletes (a trashed row
            // keeps its lesson_id occupied), so uniqueness is enforced in the
            // form request scoped to non-deleted rows; here we index for lookups.
            $table->index('lesson_id');
            $table->index(['course_id', 'status']);
            $table->index(['course_module_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
