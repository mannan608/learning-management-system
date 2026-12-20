<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('receipt_number')->unique();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();

            $table->foreignId('enrollment_batch_id')
                ->nullable()
                ->constrained('enrollment_batches')
                ->nullOnDelete();

            $table->foreignId('enrollment_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->decimal('amount', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->string('file_path')->nullable();

            $table->string('organization_name')->nullable();
            $table->string('organization_address')->nullable();
            $table->string('organization_email')->nullable();
            $table->string('organization_phone')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_id', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
