<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignment_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_submission_id')
                ->constrained('assignment_submissions')
                ->cascadeOnDelete();

            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();

            $table->decimal('marks', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->enum('decision', ['passed', 'failed', 'resubmission_required'])->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('assignment_submission_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_reviews');
    }
};
