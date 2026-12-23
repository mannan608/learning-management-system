<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('course_slots') && Schema::hasColumn('course_slots', 'uuid')) {
            Schema::table('course_slots', function (Blueprint $table) {
                $table->dropUnique('course_slots_uuid_unique');
                $table->dropColumn('uuid');
            });
        }

        if (Schema::hasTable('assignment_submissions') && Schema::hasColumn('assignment_submissions', 'course_section_row_id')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->dropIndex('assignment_submissions_course_section_row_id_index');
                $table->dropColumn('course_section_row_id');
            });
        }
    }

    public function down(): void
    {
        // Legacy columns are intentionally not restored.
    }
};
