<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $database = DB::getDatabaseName();
        $tables = DB::select(
            'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = ? AND ENGINE <> ?',
            [$database, 'BASE TABLE', 'InnoDB']
        );

        foreach ($tables as $table) {
            $name = str_replace('`', '', $table->TABLE_NAME);
            DB::statement("ALTER TABLE `{$name}` ENGINE=InnoDB");
        }
    }

    public function down(): void
    {
        // InnoDB is required for transactions and foreign key enforcement.
    }
};
