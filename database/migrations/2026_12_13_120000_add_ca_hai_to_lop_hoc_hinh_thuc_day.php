<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Bổ sung hình thức "Cả hai" (ca_hai) cho cột lop_hoc.hinh_thuc_day
    public function up(): void
    {
        if (! $this->canAlterEnum()) {
            return;
        }

        DB::statement(
            "ALTER TABLE lop_hoc MODIFY hinh_thuc_day ENUM('truc_tiep', 'truc_tuyen', 'ca_hai') "
            ."NOT NULL DEFAULT 'truc_tiep' COMMENT 'Học tại nhà, trực tuyến hoặc cả hai'"
        );
    }

    public function down(): void
    {
        if (! $this->canAlterEnum()) {
            return;
        }

        // Lớp đang dùng "ca_hai" quay về "truc_tiep" (vẫn có địa chỉ) trước khi thu hẹp ENUM
        DB::table('lop_hoc')->where('hinh_thuc_day', 'ca_hai')->update(['hinh_thuc_day' => 'truc_tiep']);

        DB::statement(
            "ALTER TABLE lop_hoc MODIFY hinh_thuc_day ENUM('truc_tiep', 'truc_tuyen') "
            ."NOT NULL DEFAULT 'truc_tiep' COMMENT 'Học tại nhà hoặc học trực tuyến'"
        );
    }

    private function canAlterEnum(): bool
    {
        return Schema::hasTable('lop_hoc')
            && Schema::hasColumn('lop_hoc', 'hinh_thuc_day')
            && in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }
};
