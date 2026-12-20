<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('enrollment_batch_id')
                ->nullable()
                ->constrained('enrollment_batches')
                ->nullOnDelete();

            $table->foreignId('enrollment_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();

            $table->string('transaction_id')->nullable()->unique();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('AUD');
            $table->string('payment_method')->nullable();

            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');

            $table->string('gateway')->nullable();
            $table->string('gateway_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['enrollment_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
