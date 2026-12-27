<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_module_lessons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_module_id')
                ->constrained('quiz_modules')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug');
           
            $table->boolean('status')->default(true);
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['quiz_module_id', 'slug']);
            $table->index(['quiz_module_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_module_lessons');
    }
};
