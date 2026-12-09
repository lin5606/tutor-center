<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lop_hoc') || ! Schema::hasColumn('lop_hoc', 'deleted_at')) {
            return;
        }

        DB::table('lop_hoc')
            ->where('trang_thai', 'da_huy')
            ->whereNull('deleted_at')
            ->update(['deleted_at' => now()]);
    }

    public function down(): void
    {
        // Existing cancellations cannot be safely distinguished from later trash actions.
    }
};
