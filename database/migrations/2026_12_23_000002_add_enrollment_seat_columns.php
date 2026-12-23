<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('enrollments')) {
            Schema::table('enrollments', function (Blueprint $table) {
                if (! Schema::hasColumn('enrollments', 'seats')) {
                    $table->unsignedSmallInteger('seats')->default(1)->after('course_slot_id');
                }
                if (! Schema::hasColumn('enrollments', 'unit_price')) {
                    $table->decimal('unit_price', 10, 2)->default(0)->after('seats');
                }
                if (! Schema::hasColumn('enrollments', 'line_total')) {
                    $table->decimal('line_total', 10, 2)->default(0)->after('unit_price');
                }
                if (! Schema::hasColumn('enrollments', 'reference')) {
                    $table->string('reference', 50)->nullable()->unique()->after('line_total');
                }
            });
        }

        if (Schema::hasTable('enrollment_batches') && ! Schema::hasColumn('enrollment_batches', 'seats_total')) {
            Schema::table('enrollment_batches', function (Blueprint $table) {
                $table->unsignedInteger('seats_total')->default(1)->after('student_id');
            });
        }

        if (Schema::hasTable('assignments') && ! Schema::hasColumn('assignments', 'passing_marks')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->decimal('passing_marks', 8, 2)->default(0)->after('total_marks');
            });
        }
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['seats', 'unit_price', 'line_total', 'reference']);
        });
        Schema::table('enrollment_batches', function (Blueprint $table) {
            $table->dropColumn('seats_total');
        });
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn('passing_marks');
        });
    }
};
