
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_content_lesson_resources', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lesson_id')
                ->constrained('course_module_lessons')
                ->cascadeOnDelete();

            // text, link, file, content, checkbox, radio
            $table->string('type', 30);

            // Common field information
            $table->string('title')->nullable();
            $table->text('url')->nullable();

            // Rich text content
            $table->longText('content')->nullable();

            // Uploaded file
            $table->string('file_path')->nullable();
            $table->string('original_file_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            // Student permissions
            $table->boolean('is_downloadable')->default(false);
            $table->boolean('is_document_submission')->default(false);

       
            // Ordering and status
            $table->unsignedInteger('order')->default(0);
            $table->string('status', 20)->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['lesson_id', 'type', 'status'],
                'content_resources_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_content_lesson_resources');
    }
};
