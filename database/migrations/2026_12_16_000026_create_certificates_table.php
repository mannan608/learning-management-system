<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_slot_id')->nullable()->constrained()->nullOnDelete();

            $table->foreignId('certificate_template_id')
                ->nullable()
                ->constrained('certificate_templates')
                ->nullOnDelete();

            $table->string('certificate_number')->unique();
            $table->date('completion_date')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->string('file_path')->nullable();

            $table->unsignedInteger('download_count')->default(0);
            $table->unsignedTinyInteger('max_downloads')->default(2);

            $table->enum('status', ['issued', 'revoked'])->default('issued');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'course_id'], 'certificate_student_course_unique');
            $table->index(['course_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
