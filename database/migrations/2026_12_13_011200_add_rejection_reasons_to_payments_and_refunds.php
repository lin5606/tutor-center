<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('thanh_toan') && ! Schema::hasColumn('thanh_toan', 'ly_do_tu_choi')) {
            Schema::table('thanh_toan', function (Blueprint $table) {
                $table->text('ly_do_tu_choi')->nullable()->after('trang_thai');
            });
        }

        if (Schema::hasTable('hoan_phi') && ! Schema::hasColumn('hoan_phi', 'ly_do_tu_choi')) {
            Schema::table('hoan_phi', function (Blueprint $table) {
                $table->text('ly_do_tu_choi')->nullable()->after('trang_thai');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('thanh_toan') && Schema::hasColumn('thanh_toan', 'ly_do_tu_choi')) {
            Schema::table('thanh_toan', function (Blueprint $table) {
                $table->dropColumn('ly_do_tu_choi');
            });
        }

        if (Schema::hasTable('hoan_phi') && Schema::hasColumn('hoan_phi', 'ly_do_tu_choi')) {
            Schema::table('hoan_phi', function (Blueprint $table) {
                $table->dropColumn('ly_do_tu_choi');
            });
        }
    }
};
