<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lop_hoc') && ! Schema::hasColumn('lop_hoc', 'deleted_at')) {
            Schema::table('lop_hoc', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lop_hoc') && Schema::hasColumn('lop_hoc', 'deleted_at')) {
            Schema::table('lop_hoc', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
