
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();

            // Parent course
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            // Fixed module types: content / quiz
            $table->string('type', 20)->default('content');

            // Module information
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();

            // Module ordering within its category
            $table->unsignedInteger('order')->default(0);

            $table->string('status', 20)->default('active');

            $table->timestamps();
            $table->softDeletes();

            // Prevent duplicate module slugs within the same course and type
            $table->unique(
                ['course_id', 'type', 'slug'],
                'course_modules_course_type_slug_unique'
            );

            $table->index(
                ['course_id', 'type', 'status'],
                'course_modules_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_modules');
    }
};
