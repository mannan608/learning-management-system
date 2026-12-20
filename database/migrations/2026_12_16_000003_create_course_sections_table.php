<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_content_category_id')
                ->constrained('course_content_categories')
                ->cascadeOnDelete();

            $table->string('section_name');
            $table->string('slug')->nullable();
            $table->json('field_types')->nullable();
            $table->longText('content')->nullable();

            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['course_content_category_id', 'slug']);
            $table->index(['course_content_category_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_sections');
    }
};
