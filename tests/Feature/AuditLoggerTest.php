<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\PaymentRefundController;
use App\Models\TaiKhoan;
use App\Notifications\SystemNotification;
use App\Support\AuditLogger;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_logger_records_the_current_admin_and_action_details(): void
    {
        $this->createAccountSchema();
        $this->createAuditLogSchema();

        $admin = TaiKhoan::create([
            'ho_ten' => 'Admin Test',
            'email' => 'admin@example.test',
            'mat_khau' => 'password',
        ]);
        $this->actingAs($admin);

        AuditLogger::log(
            'duyet_ho_so',
            'HoSoGiaSu #12',
            'Đã duyệt hồ sơ.',
        );

        $this->assertDatabaseHas('nhat_ky_hoat_dong', [
            'mataikhoan' => $admin->mataikhoan,
            'hanh_dong' => 'duyet_ho_so',
            'doi_tuong' => 'HoSoGiaSu #12',
            'mo_ta' => 'Đã duyệt hồ sơ.',
        ]);
    }

    public function test_rejecting_a_receipt_updates_status_and_writes_an_audit_log(): void
    {
        $this->createAccountSchema();
        $this->createAuditLogSchema();
        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
        });
        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->unsignedBigInteger('ma_gia_su');
            $table->decimal('so_tien', 12, 2);
            $table->string('trang_thai');
        });

        $admin = TaiKhoan::create([
            'ho_ten' => 'Admin Test',
            'email' => 'admin@example.test',
            'mat_khau' => 'password',
        ]);
        $tutor = TaiKhoan::create([
            'ho_ten' => 'Tutor Test',
            'email' => 'tutor@example.test',
            'mat_khau' => 'password',
        ]);
        DB::table('lop_hoc')->insert(['ma_lop_hoc' => 3]);
        DB::table('thanh_toan')->insert([
            'ma_thanh_toan' => 4,
            'ma_lop_hoc' => 3,
            'ma_gia_su' => $tutor->mataikhoan,
            'so_tien' => 100000,
            'trang_thai' => 'cho_xac_nhan',
        ]);
        $this->actingAs($admin);

        (new PaymentRefundController())->rejectPayment(4);

        $this->assertSame(
            'that_bai',
            DB::table('thanh_toan')->where('ma_thanh_toan', 4)->value('trang_thai'),
        );
        $this->assertDatabaseHas('nhat_ky_hoat_dong', [
            'mataikhoan' => $admin->mataikhoan,
            'hanh_dong' => 'tu_choi_bien_lai',
            'doi_tuong' => 'ThanhToan #4',
        ]);
    }

    public function test_rejecting_a_refund_stores_the_reason_and_writes_an_audit_log(): void
    {
        $this->createAccountSchema();
        $this->createAuditLogSchema();
        Schema::create('hoan_phi', function (Blueprint $table) {
            $table->id('ma_hoan_phi');
            $table->string('trang_thai');
            $table->text('ly_do_tu_choi')->nullable();
        });

        $admin = TaiKhoan::create([
            'ho_ten' => 'Admin Test',
            'email' => 'admin@example.test',
            'mat_khau' => 'password',
        ]);
        DB::table('hoan_phi')->insert([
            'ma_hoan_phi' => 5,
            'trang_thai' => 'cho_duyet',
        ]);
        $this->actingAs($admin);
        request()->merge(['ly_do_tu_choi' => 'Thiếu chứng từ.']);

        (new PaymentRefundController())->rejectRefund(5);

        $this->assertDatabaseHas('hoan_phi', [
            'ma_hoan_phi' => 5,
            'trang_thai' => 'tu_choi',
            'ly_do_tu_choi' => 'Thiếu chứng từ.',
        ]);
        $this->assertDatabaseHas('nhat_ky_hoat_dong', [
            'mataikhoan' => $admin->mataikhoan,
            'hanh_dong' => 'tu_choi_hoan_phi',
            'doi_tuong' => 'HoanPhi #5',
            'mo_ta' => 'Đã từ chối yêu cầu hoàn phí #5.',
        ]);
    }

    private function createAccountSchema(): void
    {
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email')->nullable();
            $table->string('mat_khau');
            $table->softDeletes();
        });
    }

    private function createAuditLogSchema(): void
    {
        Schema::create('nhat_ky_hoat_dong', function (Blueprint $table) {
            $table->id('ma_nhat_ky');
            $table->unsignedBigInteger('mataikhoan')->nullable();
            $table->string('hanh_dong', 100);
            $table->string('doi_tuong', 100);
            $table->text('mo_ta')->nullable();
            $table->timestamp('ngay_tao')->nullable()->useCurrent();
        });
    }
}
