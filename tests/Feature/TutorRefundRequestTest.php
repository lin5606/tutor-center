<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\PaymentRefundController;
use App\Http\Controllers\TutorPaymentController;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TutorRefundRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan')->primary();
            $table->string('ho_ten');
            $table->softDeletes();
        });

        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->unsignedBigInteger('ma_lop_hoc')->primary();
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->unsignedBigInteger('ma_gia_su_duoc_giao')->nullable();
            $table->string('tieu_de');
            $table->string('trang_thai');
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->unsignedBigInteger('ma_gia_su');
            $table->string('ma_giao_dich')->nullable();
            $table->decimal('so_tien', 12, 2);
            $table->string('phuong_thuc')->nullable();
            $table->string('anh_bien_lai')->nullable();
            $table->string('trang_thai');
            $table->timestamp('ngay_tao')->nullable();
        });

        Schema::create('hoan_phi', function (Blueprint $table) {
            $table->id('ma_hoan_phi');
            $table->unsignedBigInteger('ma_thanh_toan');
            $table->decimal('so_tien_hoan', 12, 2);
            $table->text('ly_do_hoan');
            $table->string('trang_thai');
            $table->timestamp('ngay_tao')->nullable();
        });
    }

    public function test_tutor_can_submit_a_refund_request_for_their_confirmed_payment(): void
    {
        $this->createPayment();
        $tutor = new TaiKhoan;
        $tutor->mataikhoan = 7;
        $request = Request::create('/gia-su/thanh-toan/11/yeu-cau-hoan-phi', 'POST', [
            'so_tien_hoan' => '250.00',
            'ly_do_hoan' => 'Lớp học đã kết thúc sớm.',
        ]);
        $request->setUserResolver(fn () => $tutor);

        (new TutorPaymentController)->requestRefund($request, 11);

        $this->assertDatabaseHas('hoan_phi', [
            'ma_thanh_toan' => 11,
            'so_tien_hoan' => '250.00',
            'ly_do_hoan' => 'Lớp học đã kết thúc sớm.',
            'trang_thai' => 'cho_duyet',
        ]);
    }

    public function test_submitting_payment_proof_updates_the_assigned_fee_without_creating_a_duplicate(): void
    {
        Storage::fake('public');
        $this->createPayment('cho_thanh_toan', 'cho_dong_phi');

        $tutor = new TaiKhoan;
        $tutor->mataikhoan = 7;
        $request = Request::create(
            '/gia-su/thanh-toan/21/nop-minh-chung',
            'POST',
            [
                'phuong_thuc' => 'chuyen_khoan',
                'ma_giao_dich' => 'BANK-001',
            ],
            [],
            ['anh_bien_lai' => UploadedFile::fake()->image('receipt.png')]
        );
        $request->setUserResolver(fn () => $tutor);

        (new TutorPaymentController)->submitProof($request, 21);

        $this->assertDatabaseCount('thanh_toan', 1);
        $this->assertDatabaseHas('thanh_toan', [
            'ma_thanh_toan' => 11,
            'so_tien' => '1000.00',
            'phuong_thuc' => 'chuyen_khoan',
            'ma_giao_dich' => 'BANK-001',
            'trang_thai' => 'cho_xac_nhan',
        ]);
        Storage::disk('public')->assertExists(
            DB::table('thanh_toan')->where('ma_thanh_toan', 11)->value('anh_bien_lai')
        );
    }

    public function test_submitting_cash_payment_does_not_require_transaction_code_or_receipt(): void
    {
        $this->createPayment('cho_thanh_toan', 'cho_dong_phi');

        $tutor = new TaiKhoan;
        $tutor->mataikhoan = 7;
        $request = Request::create(
            '/gia-su/thanh-toan/21/nop-minh-chung',
            'POST',
            ['phuong_thuc' => 'tien_mat']
        );
        $request->setUserResolver(fn () => $tutor);

        (new TutorPaymentController)->submitProof($request, 21);

        $this->assertDatabaseHas('thanh_toan', [
            'ma_thanh_toan' => 11,
            'phuong_thuc' => 'tien_mat',
            'ma_giao_dich' => null,
            'anh_bien_lai' => null,
            'trang_thai' => 'cho_xac_nhan',
        ]);
    }

    public function test_tutor_cannot_request_more_than_the_unreserved_payment_amount(): void
    {
        $this->createPayment();
        DB::table('hoan_phi')->insert([
            'ma_thanh_toan' => 11,
            'so_tien_hoan' => 700,
            'ly_do_hoan' => 'Yêu cầu đang chờ duyệt.',
            'trang_thai' => 'cho_duyet',
        ]);

        $tutor = new TaiKhoan;
        $tutor->mataikhoan = 7;
        $request = Request::create('/gia-su/thanh-toan/11/yeu-cau-hoan-phi', 'POST', [
            'so_tien_hoan' => '400.00',
            'ly_do_hoan' => 'Yêu cầu vượt số dư còn lại.',
        ]);
        $request->setUserResolver(fn () => $tutor);

        $response = (new TutorPaymentController)->requestRefund($request, 11);

        $this->assertTrue($response->isRedirect());
        $this->assertSame('Số tiền đề xuất vượt quá số tiền còn lại có thể hoàn.', session('error'));

        $this->assertDatabaseCount('hoan_phi', 1);
    }

    public function test_tutor_cannot_request_a_refund_for_another_tutors_payment(): void
    {
        $this->createPayment();
        $tutor = new TaiKhoan;
        $tutor->mataikhoan = 99;
        $request = Request::create('/gia-su/thanh-toan/11/yeu-cau-hoan-phi', 'POST', [
            'so_tien_hoan' => '100.00',
            'ly_do_hoan' => 'Không thuộc giao dịch của tôi.',
        ]);
        $request->setUserResolver(fn () => $tutor);

        $response = (new TutorPaymentController)->requestRefund($request, 11);

        $this->assertTrue($response->isRedirect());
        $this->assertSame('Không tìm thấy giao dịch thanh toán của bạn.', session('error'));

        $this->assertDatabaseCount('hoan_phi', 0);
    }

    public function test_admin_index_separates_pending_requests_from_processed_refunds(): void
    {
        $this->createPayment();
        DB::table('tai_khoan')->insert([
            'mataikhoan' => 8,
            'ho_ten' => 'Phụ huynh',
        ]);
        DB::table('hoan_phi')->insert([
            [
                'ma_hoan_phi' => 1,
                'ma_thanh_toan' => 11,
                'so_tien_hoan' => 250,
                'ly_do_hoan' => 'Yêu cầu đang chờ.',
                'trang_thai' => 'cho_duyet',
            ],
            [
                'ma_hoan_phi' => 2,
                'ma_thanh_toan' => 11,
                'so_tien_hoan' => 100,
                'ly_do_hoan' => 'Đã bị từ chối.',
                'trang_thai' => 'tu_choi',
            ],
        ]);

        $request = Request::create('/admin/thanh-toan');
        $request->setUserResolver(fn () => new class
        {
            public function hasPermission(string $permission): bool
            {
                return $permission === 'hoan_phi.xu_ly';
            }
        });

        $view = (new PaymentRefundController)->index($request);

        $this->assertCount(1, $view->getData()['danhSachYeuCauHoanPhi']);
        $this->assertCount(1, $view->getData()['danhSachHoanPhi']);
        $this->assertCount(0, $view->getData()['danhSachThanhToan']);
        $this->assertFalse($view->getData()['canManagePayments']);
        $this->assertSame(
            'Gia sư',
            $view->getData()['danhSachYeuCauHoanPhi']->first()->ten_gia_su
        );
        $this->assertSame(
            'Yêu cầu đang chờ.',
            $view->getData()['danhSachYeuCauHoanPhi']->first()->ly_do_hoan
        );
        $this->assertSame(
            250.0,
            (float) $view->getData()['danhSachYeuCauHoanPhi']->first()->so_tien_hoan
        );
    }

    public function test_admin_can_approve_a_pending_refund_request(): void
    {
        Schema::create('nhat_ky_hoat_dong', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mataikhoan')->nullable();
            $table->string('hanh_dong');
            $table->string('doi_tuong');
            $table->text('mo_ta')->nullable();
            $table->timestamp('ngay_tao')->nullable();
        });
        $this->createPayment();
        DB::table('hoan_phi')->insert([
            'ma_hoan_phi' => 1,
            'ma_thanh_toan' => 11,
            'so_tien_hoan' => 250,
            'ly_do_hoan' => 'Yêu cầu đang chờ.',
            'trang_thai' => 'cho_duyet',
        ]);

        (new PaymentRefundController)->approveRefund(1);

        $this->assertDatabaseHas('hoan_phi', [
            'ma_hoan_phi' => 1,
            'trang_thai' => 'da_hoan_tien',
        ]);
        $this->assertDatabaseHas('nhat_ky_hoat_dong', [
            'hanh_dong' => 'duyet_hoan_phi',
            'doi_tuong' => 'HoanPhi #1',
        ]);
    }

    private function createPayment(string $status = 'da_xac_nhan', string $classStatus = 'dang_day'): void
    {
        DB::table('tai_khoan')->insert([
            'mataikhoan' => 7,
            'ho_ten' => 'Gia sư',
        ]);
        DB::table('lop_hoc')->insert([
            'ma_lop_hoc' => 21,
            'ma_phu_huynh' => 8,
            'ma_gia_su_duoc_giao' => 7,
            'tieu_de' => 'Lớp Toán',
            'trang_thai' => $classStatus,
        ]);
        DB::table('thanh_toan')->insert([
            'ma_thanh_toan' => 11,
            'ma_lop_hoc' => 21,
            'ma_gia_su' => 7,
            'ma_giao_dich' => 'TX-001',
            'so_tien' => 1000,
            'trang_thai' => $status,
            'ngay_tao' => now(),
        ]);
    }
}
