<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_permission_role_permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_permission_role_id');

            $table->string('permissionable_type');
            $table->unsignedBigInteger('permissionable_id');

            $table->timestamps();

            $table->foreign('course_permission_role_id', 'cprp_role_fk')
                ->references('id')
                ->on('course_permission_roles')
                ->cascadeOnDelete();

            $table->unique(
                ['course_permission_role_id', 'permissionable_type', 'permissionable_id'],
                'cprp_role_permission_unique'
            );
            $table->index(
                ['permissionable_type', 'permissionable_id'],
                'cprp_permissionable_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_permission_role_permissions');
    }
};
