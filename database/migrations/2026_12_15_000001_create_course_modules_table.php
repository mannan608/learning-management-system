
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('type', ['content', 'quiz'])
                ->default('content');

            $table->string('title');
            $table->string('slug');

            $table->text('description')->nullable();

            $table->unsignedInteger('order')->default(0);

            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['course_id', 'type', 'slug'],
                'course_module_slug_unique'
            );

            $table->index(['course_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_modules');
    }
};
