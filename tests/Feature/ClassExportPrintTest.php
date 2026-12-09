<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\ClassManagementController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ClassExportPrintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan')->primary();
            $table->string('ho_ten');
            $table->string('so_dien_thoai')->nullable();
            $table->softDeletes();
        });

        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->unsignedBigInteger('ma_mon_hoc')->primary();
            $table->string('ten_mon_hoc');
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->unsignedBigInteger('ma_mon_hoc');
            $table->unsignedBigInteger('ma_gia_su_duoc_giao')->nullable();
            $table->string('tieu_de');
            $table->string('khoi_lop');
            $table->string('hinh_thuc_day');
            $table->string('quan_huyen')->nullable();
            $table->string('dia_chi_rieng_tu')->nullable();
            $table->decimal('muc_gia', 12, 2);
            $table->string('don_vi_gia');
            $table->text('yeu_cau_them')->nullable();
            $table->string('trang_thai');
            $table->text('ly_do_tu_choi')->nullable();
            $table->timestamp('ngay_tao')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->unsignedBigInteger('ma_gia_su');
            $table->decimal('so_tien', 12, 2);
            $table->string('phuong_thuc');
            $table->string('ma_giao_dich')->nullable();
            $table->string('anh_bien_lai')->nullable();
            $table->string('trang_thai');
            $table->timestamp('ngay_tao')->nullable();
        });

        Schema::create('lich_hoc', function (Blueprint $table) {
            $table->id('ma_lich_hoc');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->string('thu_trong_tuan');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
        });
    }

    public function test_class_csv_has_utf8_bom_and_respects_status_filter(): void
    {
        $this->createAssignedClass(31, 'Lớp Toán', 'dang_day');
        $this->createAssignedClass(32, 'Lớp Văn', 'da_dang');

        $response = (new ClassManagementController)->exportCsv(
            Request::create('/admin/lop-hoc/xuat-csv', 'GET', ['trang_thai' => 'dang_day'])
        );

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Lớp Toán', $csv);
        $this->assertStringNotContainsString('Lớp Văn', $csv);
        $this->assertSame('text/csv; charset=UTF-8', $response->headers->get('Content-Type'));
    }

    public function test_print_assignment_includes_assigned_tutor_and_print_action(): void
    {
        $this->createAssignedClass(31, 'Lớp Toán', 'cho_dong_phi');
        DB::table('thanh_toan')->insert([
            'ma_thanh_toan' => 41,
            'ma_lop_hoc' => 31,
            'ma_gia_su' => 2,
            'so_tien' => 750000,
            'phuong_thuc' => 'chuyen_khoan',
            'trang_thai' => 'cho_thanh_toan',
        ]);
        DB::table('lich_hoc')->insert([
            'ma_lop_hoc' => 31,
            'thu_trong_tuan' => 'thu_2',
            'gio_bat_dau' => '18:00',
            'gio_ket_thuc' => '19:30',
        ]);

        $view = (new ClassManagementController)->printAssignment(31);
        $html = $view->render();

        $this->assertSame('admin.print_class_assignment', $view->name());
        $this->assertStringContainsString('Gia sư thử', $html);
        $this->assertStringContainsString('PHIẾU GIAO LỚP', $html);
        $this->assertStringContainsString('@media print', $html);
        $this->assertStringContainsString('window.print()', $html);
    }

    private function createAssignedClass(int $id, string $title, string $status): void
    {
        DB::table('tai_khoan')->insertOrIgnore([
            [
                'mataikhoan' => 1,
                'ho_ten' => 'Phụ huynh thử',
                'so_dien_thoai' => '0900000001',
            ],
            [
                'mataikhoan' => 2,
                'ho_ten' => 'Gia sư thử',
                'so_dien_thoai' => '0900000002',
            ],
        ]);

        DB::table('mon_hoc')->insert([
            'ma_mon_hoc' => $id,
            'ten_mon_hoc' => 'Toán',
        ]);

        DB::table('lop_hoc')->insert([
            'ma_lop_hoc' => $id,
            'ma_phu_huynh' => 1,
            'ma_mon_hoc' => $id,
            'ma_gia_su_duoc_giao' => 2,
            'tieu_de' => $title,
            'khoi_lop' => 'Lớp 9',
            'hinh_thuc_day' => 'truc_tiep',
            'quan_huyen' => 'Quận 1',
            'muc_gia' => 250000,
            'don_vi_gia' => 'theo_buoi',
            'trang_thai' => $status,
            'ngay_tao' => now(),
        ]);
    }
}
