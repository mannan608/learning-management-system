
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

            // Parent module
            $table->foreignId('module_id')
                ->constrained('course_modules')
                ->cascadeOnDelete();

            // Lesson information
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();

            // Lesson ordering within a module
            $table->unsignedInteger('order')->default(0);

            $table->string('status', 20)->default('active');

            $table->timestamps();
            $table->softDeletes();

            // Prevent duplicate lesson slugs within the same module
            $table->unique(
                ['module_id', 'slug'],
                'course_module_lessons_module_slug_unique'
            );

            $table->index(
                ['module_id', 'status'],
                'course_module_lessons_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_module_lessons');
    }
};
