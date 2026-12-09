<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\PaymentRefundController;
use App\Http\Controllers\TutorPaymentController;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;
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
            $table->string('tieu_de');
            $table->string('trang_thai');
        });

        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->unsignedBigInteger('ma_gia_su');
            $table->string('ma_giao_dich')->nullable();
            $table->decimal('so_tien', 12, 2);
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

        try {
            (new TutorPaymentController)->requestRefund($request, 11);
            $this->fail('Expected the request to be rejected.');
        } catch (HttpException $exception) {
            $this->assertSame(422, $exception->getStatusCode());
        }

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

        try {
            (new TutorPaymentController)->requestRefund($request, 11);
            $this->fail('Expected another tutor’s payment to be inaccessible.');
        } catch (HttpException $exception) {
            $this->assertSame(404, $exception->getStatusCode());
        }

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

        $view = (new PaymentRefundController)->index();

        $this->assertCount(1, $view->getData()['danhSachYeuCauHoanPhi']);
        $this->assertCount(1, $view->getData()['danhSachHoanPhi']);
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
    }

    private function createPayment(string $status = 'da_xac_nhan'): void
    {
        DB::table('tai_khoan')->insert([
            'mataikhoan' => 7,
            'ho_ten' => 'Gia sư',
        ]);
        DB::table('lop_hoc')->insert([
            'ma_lop_hoc' => 21,
            'ma_phu_huynh' => 8,
            'tieu_de' => 'Lớp Toán',
            'trang_thai' => 'dang_day',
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
