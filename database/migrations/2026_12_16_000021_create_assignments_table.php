<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_slot_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();

            $table->decimal('total_marks', 8, 2)->default(100);
            $table->timestamp('due_date')->nullable();
            $table->string('attachment')->nullable();

            $table->enum('assignment_type', ['all_students', 'individual'])->default('all_students');
            $table->enum('status', ['draft', 'active', 'inactive'])->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'status']);
            $table->index('course_slot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
