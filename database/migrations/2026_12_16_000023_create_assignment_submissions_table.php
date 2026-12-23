<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();

            $table->unsignedSmallInteger('attempt_number')->default(1);

            $table->string('file')->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->enum('status', ['submitted', 'under_review', 'graded', 'resubmission_required'])
                ->default('submitted');

            $table->decimal('marks', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->boolean('passed')->nullable();

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['assignment_id', 'student_id', 'attempt_number'], 'assignment_submission_attempt_unique');
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
