<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Optional course category
            $table->foreignId('course_category_id')
                ->nullable()
                ->constrained('course_categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string('name');
            $table->string('code')->nullable();
            $table->string('cricos')->nullable();
            $table->string('slug')->unique();

            $table->longText('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('duration')->nullable();

            // Optional CPR inclusion
            $table->json('includes_cpr')->nullable();

            $table->string('thumbnail')->nullable();

            $table->enum('status', ['active', 'inactive'])
                ->default('active');
            $table->boolean('is_enrollment_open')->default(true);

            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
