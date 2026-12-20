<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('enrollment_batch_id')
                ->nullable()
                ->constrained('enrollment_batches')
                ->nullOnDelete();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_slot_id')->constrained()->cascadeOnDelete();

            $table->foreignId('course_permission_role_id')
                ->nullable()
                ->constrained('course_permission_roles')
                ->nullOnDelete();

            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('status', ['pending', 'approved', 'confirmed', 'cancelled', 'rejected'])
                ->default('pending');
            $table->timestamp('enrolled_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'course_slot_id']);
            $table->index(['course_slot_id', 'status']);
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
