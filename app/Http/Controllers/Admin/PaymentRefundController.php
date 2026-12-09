<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use App\Notifications\SystemNotification;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentRefundController extends Controller
{
    /**
     * Trang quản lý thanh toán và hoàn phí.
     */
    public function index()
    {
        // Danh sách giao dịch thanh toán
        $danhSachThanhToan = DB::table('thanh_toan as tt')
            ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
            ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
            ->join('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->select(
                'tt.*',
                'lh.tieu_de',
                'lh.trang_thai as trang_thai_lop',
                'gs.ho_ten as ten_gia_su',
                'ph.ho_ten as ten_phu_huynh'
            )
            ->orderByDesc('tt.ngay_tao')
            ->get();

        // Chỉ giao dịch đã xác nhận mới được chọn để tạo phiếu hoàn phí
        $giaoDichCoTheHoan = DB::table('thanh_toan as tt')
            ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
            ->join('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->where('tt.trang_thai', 'da_xac_nhan')
            ->select(
                'tt.ma_thanh_toan',
                'tt.so_tien',
                'tt.ma_giao_dich',
                'ph.ho_ten as ten_phu_huynh'
            )
            ->orderByDesc('tt.ngay_tao')
            ->get()
            ->map(function ($giaoDich) {
                $daHoan = DB::table('hoan_phi')
                    ->where('ma_thanh_toan', $giaoDich->ma_thanh_toan)
                    ->where('trang_thai', '!=', 'tu_choi')
                    ->sum('so_tien_hoan');

                $giaoDich->so_tien_con_lai = max(
                    0,
                    (float) $giaoDich->so_tien - (float) $daHoan
                );

                return $giaoDich;
            })
            ->filter(fn ($giaoDich) => $giaoDich->so_tien_con_lai > 0)
            ->values();

        // Danh sách phiếu hoàn phí
        $danhSachHoanPhi = DB::table('hoan_phi as hp')
            ->join('thanh_toan as tt', 'hp.ma_thanh_toan', '=', 'tt.ma_thanh_toan')
            ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
            ->join('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->select(
                'hp.*',
                'tt.ma_giao_dich',
                'tt.ma_thanh_toan',
                'ph.ho_ten as ten_phu_huynh',
                'lh.tieu_de'
            )
            ->orderByDesc('hp.ngay_tao')
            ->get();

        return view('admin.payments_refunds', compact(
            'danhSachThanhToan',
            'giaoDichCoTheHoan',
            'danhSachHoanPhi'
        ));
    }

    /**
     * Xác nhận thanh toán và mở trạng thái lớp học.
     */
    public function confirmPayment($id)
    {
        $maGiaSu = DB::transaction(function () use ($id) {
            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

            if ($thanhToan->trang_thai !== 'cho_xac_nhan') {
                abort(422, 'Giao dịch này không ở trạng thái chờ xác nhận.');
            }

            DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->update([
                    'trang_thai' => 'da_xac_nhan',
                ]);

            // Chỉ chuyển lớp sang đang dạy khi giao dịch được xác nhận.
            DB::table('lop_hoc')
                ->where('ma_lop_hoc', $thanhToan->ma_lop_hoc)
                ->update([
                    'trang_thai' => 'dang_day',
                ]);

            AuditLogger::log(
                'xac_nhan_thanh_toan',
                "ThanhToan #{$id}",
                "Đã xác nhận biên lai cho lớp #{$thanhToan->ma_lop_hoc}.",
            );

            return $thanhToan->ma_gia_su;
        });

        TaiKhoan::findOrFail($maGiaSu)->notify(new SystemNotification(
            "Thanh toán cho lớp #{$id} đã được xác nhận. Lớp học đã chuyển sang trạng thái đang dạy.",
            route('tutor.payments.index', [], false),
        ));

        return back()->with(
            'success',
            'Đã xác nhận thanh toán và cập nhật trạng thái lớp học thành Đang dạy.'
        );
    }

    /**
     * Từ chối biên lai thanh toán.
     */
    public function rejectPayment($id)
    {
        $maGiaSu = DB::transaction(function () use ($id) {
            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

            if ($thanhToan->trang_thai !== 'cho_xac_nhan') {
                abort(422, 'Giao dịch này không ở trạng thái chờ xác nhận.');
            }

            DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->update([
                    'trang_thai' => 'that_bai',
                ]);

            AuditLogger::log(
                'tu_choi_bien_lai',
                "ThanhToan #{$id}",
                "Đã từ chối biên lai thanh toán cho lớp #{$thanhToan->ma_lop_hoc}.",
            );

            return $thanhToan->ma_gia_su;
        });

        TaiKhoan::findOrFail($maGiaSu)->notify(new SystemNotification(
            "Biên lai thanh toán cho lớp #{$id} đã bị từ chối. Vui lòng kiểm tra và gửi lại thông tin thanh toán.",
            route('tutor.payments.index', [], false),
        ));

        return back()->with('success', 'Đã từ chối biên lai thanh toán.');
    }

    /**
     * Tạo phiếu hoàn phí.
     */
    public function storeRefund(Request $request)
    {
        $validated = $request->validate([
            'ma_thanh_toan' => ['required', 'integer', 'exists:thanh_toan,ma_thanh_toan'],
            'so_tien_hoan' => ['required', 'numeric', 'min:1'],
            'ly_do_hoan' => ['required', 'string', 'max:2000'],
        ], [
            'ma_thanh_toan.required' => 'Vui lòng chọn giao dịch gốc.',
            'ma_thanh_toan.exists' => 'Giao dịch thanh toán không tồn tại.',
            'so_tien_hoan.required' => 'Vui lòng nhập số tiền hoàn.',
            'so_tien_hoan.numeric' => 'Số tiền hoàn phải là số.',
            'so_tien_hoan.min' => 'Số tiền hoàn phải lớn hơn 0.',
            'ly_do_hoan.required' => 'Vui lòng nhập lý do hoàn phí.',
        ]);

        DB::transaction(function () use ($validated) {
            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $validated['ma_thanh_toan'])
                ->lockForUpdate()
                ->first();

            abort_if(!$thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

            if ($thanhToan->trang_thai !== 'da_xac_nhan') {
                abort(422, 'Chỉ được tạo phiếu hoàn phí từ giao dịch đã xác nhận.');
            }

            $tongTienDaHoan = DB::table('hoan_phi')
                ->where('ma_thanh_toan', $thanhToan->ma_thanh_toan)
                ->where('trang_thai', '!=', 'tu_choi')
                ->sum('so_tien_hoan');

            $soTienConLai = (float) $thanhToan->so_tien - (float) $tongTienDaHoan;

            if ((float) $validated['so_tien_hoan'] > $soTienConLai) {
                abort(422, 'Số tiền hoàn vượt quá số tiền còn lại của giao dịch.');
            }

            DB::table('hoan_phi')->insert([
                'ma_thanh_toan' => $thanhToan->ma_thanh_toan,
                'so_tien_hoan' => $validated['so_tien_hoan'],
                'ly_do_hoan' => $validated['ly_do_hoan'],
                'trang_thai' => 'cho_duyet',
                'ngay_tao' => now(),
            ]);

            TaiKhoan::findOrFail($thanhToan->ma_gia_su)->notify(new SystemNotification(
                "Đã tạo yêu cầu hoàn phí cho giao dịch #{$thanhToan->ma_thanh_toan}.",
                route('tutor.payments.index', [], false),
            ));
        });

        return back()->with('success', 'Đã tạo phiếu hoàn phí thành công.');
    }

    /**
     * Duyệt phiếu hoàn phí.
     */
    public function approveRefund($id)
    {
        DB::transaction(function () use ($id) {
            $phieu = DB::table('hoan_phi')
                ->where('ma_hoan_phi', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404, 'Không tìm thấy phiếu hoàn phí.');

            if ($phieu->trang_thai !== 'cho_duyet') {
                abort(422, 'Phiếu hoàn phí này đã được xử lý.');
            }

            DB::table('hoan_phi')
                ->where('ma_hoan_phi', $id)
                ->update([
                    'trang_thai' => 'da_hoan_tien',
                ]);

            $maGiaSu = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $phieu->ma_thanh_toan)
                ->value('ma_gia_su');

            TaiKhoan::findOrFail($maGiaSu)->notify(new SystemNotification(
                "Yêu cầu hoàn phí #{$id} đã được duyệt.",
                route('tutor.payments.index', [], false),
            ));
        });

        return back()->with('success', 'Đã duyệt phiếu hoàn phí.');
    }

    /**
     * Từ chối phiếu hoàn phí.
     */
    public function rejectRefund($id)
    {
        $phieu = DB::table('hoan_phi')
            ->where('ma_hoan_phi', $id)
            ->first();

        abort_if(!$phieu, 404, 'Không tìm thấy phiếu hoàn phí.');

        if ($phieu->trang_thai !== 'cho_duyet') {
            return back()->with('error', 'Phiếu hoàn phí này đã được xử lý.');
        }

        DB::table('hoan_phi')
            ->where('ma_hoan_phi', $id)
            ->update([
                'trang_thai' => 'tu_choi',
            ]);

        $maGiaSu = DB::table('thanh_toan')
            ->where('ma_thanh_toan', $phieu->ma_thanh_toan)
            ->value('ma_gia_su');

        TaiKhoan::findOrFail($maGiaSu)->notify(new SystemNotification(
            "Yêu cầu hoàn phí #{$id} đã bị từ chối.",
            route('tutor.payments.index', [], false),
        ));

        return back()->with('success', 'Đã từ chối phiếu hoàn phí.');
    }
}
