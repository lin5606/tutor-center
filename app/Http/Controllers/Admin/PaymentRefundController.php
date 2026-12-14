<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PaymentRefundController extends Controller
{
    /**
     * Trang quản lý thanh toán và hoàn phí.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $canManagePayments = $user->hasPermission('thanh_toan.xac_nhan');
        $canManageRefunds = $user->hasPermission('hoan_phi.xu_ly');

        // Danh sách giao dịch thanh toán
        $danhSachThanhToan = $canManagePayments
            ? DB::table('thanh_toan as tt')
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
                ->orderByDesc('tt.ma_thanh_toan')
                ->paginate(10, ['*'], 'payment_page')
                ->withQueryString()
                ->appends(['tab' => 'payment'])
            : collect();
        $phieuHoanTheoGiaoDich = $canManagePayments && $canManageRefunds
            ? DB::table('hoan_phi')
                ->whereIn(
                    'ma_thanh_toan',
                    $danhSachThanhToan->pluck('ma_thanh_toan')
                )
                ->get()
                ->groupBy('ma_thanh_toan')
            : collect();
        // Chỉ giao dịch đã xác nhận mới được chọn để tạo phiếu hoàn phí
        $giaoDichCoTheHoan = $canManageRefunds
            ? DB::table('thanh_toan as tt')
                ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
                ->where('tt.trang_thai', 'da_xac_nhan')
                ->select(
                    'tt.ma_thanh_toan',
                    'tt.so_tien',
                    'tt.ma_giao_dich',
                    'gs.ho_ten as ten_gia_su',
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
                ->values()
            : collect();

        $queryHoanPhi = function () {
            return DB::table('hoan_phi as hp')
                ->join('thanh_toan as tt', 'hp.ma_thanh_toan', '=', 'tt.ma_thanh_toan')
                ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
                ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
                ->select(
                    'hp.*',
                    'tt.ma_giao_dich',
                    'tt.ma_thanh_toan',
                    'tt.so_tien as so_tien_thanh_toan',
                    'tt.ma_gia_su',
                    'gs.ho_ten as ten_gia_su',
                    'lh.ma_lop_hoc',
                    'lh.tieu_de'
                );
        };

        $danhSachYeuCauHoanPhi = $canManageRefunds
            ? $queryHoanPhi()
                ->where('hp.trang_thai', 'cho_duyet')
                ->orderByDesc('hp.ngay_tao')
                ->orderByDesc('hp.ma_hoan_phi')
                ->paginate(5, ['*'], 'pending_page')
                ->withQueryString()
                ->appends(['tab' => 'refund'])
            : collect();

        $danhSachHoanPhi = $canManageRefunds
            ? $queryHoanPhi()
                ->where('hp.trang_thai', '!=', 'cho_duyet')
                ->orderByDesc('hp.ngay_tao')
                ->orderBy('hp.ma_hoan_phi')
                ->paginate(10, ['*'], 'history_page')
                ->withQueryString()
                ->appends(['tab' => 'refund'])
                ->fragment('lich-su-hoan-phi')
            : collect();

        return view('admin.payments_refunds', compact(
            'canManagePayments',
            'canManageRefunds',
            'danhSachThanhToan',
            'giaoDichCoTheHoan',
            'danhSachYeuCauHoanPhi',
            'phieuHoanTheoGiaoDich',
            'danhSachHoanPhi'
        ));
    }

    /**
     * Xuất báo cáo thu phí và hoàn phí theo tháng hoặc khoảng ngày.
     */
    public function exportReport(Request $request)
    {
        $user = $request->user();
        abort_unless(
            $user && (
                $user->hasPermission('thanh_toan.xac_nhan')
                || $user->hasPermission('hoan_phi.xu_ly')
            ),
            403
        );

        $validator = Validator::make($request->all(), [
            'month' => ['nullable', 'date_format:Y-m'],
            'from' => ['nullable', 'required_with:to', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], [
            'month.date_format' => 'Tháng không đúng định dạng.',
            'from.required_with' => 'Vui lòng nhập đầy đủ khoảng ngày.',
            'from.date_format' => 'Ngày bắt đầu không hợp lệ.',
            'to.required_with' => 'Vui lòng nhập đầy đủ khoảng ngày.',
            'to.date_format' => 'Ngày kết thúc không hợp lệ.',
            'to.after_or_equal' => 'Ngày kết thúc phải từ ngày bắt đầu trở đi.',
        ]);
        $validator->after(function ($validator) use ($request) {
            if (! $request->filled('month') && (! $request->filled('from') || ! $request->filled('to'))) {
                $validator->errors()->add('month', 'Vui lòng chọn tháng hoặc nhập đầy đủ khoảng ngày.');
            }
        });
        $filters = $validator->validate();

        $applyDateFilter = function ($query, string $column) use ($filters) {
            if (! empty($filters['from']) && ! empty($filters['to'])) {
                $query->whereDate($column, '>=', $filters['from'])
                    ->whereDate($column, '<=', $filters['to']);
            } elseif (! empty($filters['month'])) {
                [$year, $month] = explode('-', $filters['month']);
                $query->whereYear($column, $year)->whereMonth($column, $month);
            }

            return $query;
        };

        $period = ! empty($filters['from']) && ! empty($filters['to'])
            ? $filters['from'].'_den_'.$filters['to']
            : $filters['month'];

        $canManagePayments = $user->hasPermission('thanh_toan.xac_nhan');
        $canManageRefunds = $user->hasPermission('hoan_phi.xu_ly');

        return response()->streamDownload(function () use ($applyDateFilter, $canManagePayments, $canManageRefunds) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Loại giao dịch', 'Mã phiếu', 'Mã giao dịch', 'Lớp học', 'Gia sư', 'Ngày', 'Số tiền (VND)', 'Trạng thái']);

            if ($canManagePayments) {
                $thanhToans = $applyDateFilter(
                    DB::table('thanh_toan as tt')
                        ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
                        ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
                        ->where('tt.trang_thai', 'da_xac_nhan')
                        ->select('tt.ma_thanh_toan', 'tt.ma_giao_dich', 'tt.so_tien', 'tt.ngay_tao', 'lh.tieu_de', 'gs.ho_ten as ten_gia_su'),
                    'tt.ngay_tao'
                )->orderBy('tt.ngay_tao')->cursor();

                foreach ($thanhToans as $thanhToan) {
                    fputcsv($output, [
                        'Thu phí',
                        '#PAY-'.$thanhToan->ma_thanh_toan,
                        $this->safeCsvValue($thanhToan->ma_giao_dich),
                        $this->safeCsvValue($thanhToan->tieu_de),
                        $this->safeCsvValue($thanhToan->ten_gia_su),
                        $thanhToan->ngay_tao,
                        $thanhToan->so_tien,
                        'Đã xác nhận',
                    ]);
                }
            }

            if ($canManageRefunds) {
                $hoanPhis = $applyDateFilter(
                    DB::table('hoan_phi as hp')
                        ->join('thanh_toan as tt', 'hp.ma_thanh_toan', '=', 'tt.ma_thanh_toan')
                        ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
                        ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
                        ->where('hp.trang_thai', 'da_hoan_tien')
                        ->select('hp.ma_hoan_phi', 'hp.so_tien_hoan', 'hp.ngay_tao', 'tt.ma_giao_dich', 'tt.ma_thanh_toan', 'lh.tieu_de', 'gs.ho_ten as ten_gia_su'),
                    'hp.ngay_tao'
                )->orderBy('hp.ngay_tao')->cursor();

                foreach ($hoanPhis as $hoanPhi) {
                    fputcsv($output, [
                        'Hoàn phí',
                        '#RF-'.$hoanPhi->ma_hoan_phi,
                        $this->safeCsvValue($hoanPhi->ma_giao_dich ?: '#PAY-'.$hoanPhi->ma_thanh_toan),
                        $this->safeCsvValue($hoanPhi->tieu_de),
                        $this->safeCsvValue($hoanPhi->ten_gia_su),
                        $hoanPhi->ngay_tao,
                        $hoanPhi->so_tien_hoan,
                        'Đã hoàn tiền',
                    ]);
                }
            }

            fclose($output);
        }, 'bao-cao-thu-hoan-phi-'.$period.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * In biên nhận thanh toán đã xác nhận.
     */
    public function printPaymentReceipt($id)
    {
        $payment = DB::table('thanh_toan as tt')
            ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
            ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
            ->join('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->where('tt.ma_thanh_toan', $id)
            ->where('tt.trang_thai', 'da_xac_nhan')
            ->select('tt.*', 'lh.tieu_de', 'gs.ho_ten as ten_gia_su', 'ph.ho_ten as ten_phu_huynh')
            ->first();

        abort_if(! $payment, 404, 'Không tìm thấy biên nhận thanh toán đã xác nhận.');

        return view('admin.print_receipt', [
            'loai' => 'Biên nhận thu phí',
            'maPhieu' => '#PAY-'.$payment->ma_thanh_toan,
            'maGiaoDich' => $payment->ma_giao_dich,
            'lopHoc' => $payment->tieu_de,
            'phuHuynh' => $payment->ten_phu_huynh,
            'giaSu' => $payment->ten_gia_su,
            'soTien' => $payment->so_tien,
            'ngay' => $payment->ngay_tao,
            'trangThai' => 'Đã xác nhận',
            'lyDo' => null,
        ]);
    }

    /**
     * In biên nhận hoàn phí đã thực hiện.
     */
    public function printRefundReceipt($id)
    {
        $refund = DB::table('hoan_phi as hp')
            ->join('thanh_toan as tt', 'hp.ma_thanh_toan', '=', 'tt.ma_thanh_toan')
            ->join('lop_hoc as lh', 'tt.ma_lop_hoc', '=', 'lh.ma_lop_hoc')
            ->join('tai_khoan as gs', 'tt.ma_gia_su', '=', 'gs.mataikhoan')
            ->join('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->where('hp.ma_hoan_phi', $id)
            ->where('hp.trang_thai', 'da_hoan_tien')
            ->select('hp.*', 'tt.ma_giao_dich', 'tt.ma_thanh_toan', 'lh.tieu_de', 'gs.ho_ten as ten_gia_su', 'ph.ho_ten as ten_phu_huynh')
            ->first();

        abort_if(! $refund, 404, 'Không tìm thấy biên nhận hoàn phí đã thực hiện.');

        return view('admin.print_receipt', [
            'loai' => 'Biên nhận hoàn phí',
            'maPhieu' => '#RF-'.$refund->ma_hoan_phi,
            'maGiaoDich' => $refund->ma_giao_dich ?: '#PAY-'.$refund->ma_thanh_toan,
            'lopHoc' => $refund->tieu_de,
            'phuHuynh' => $refund->ten_phu_huynh,
            'giaSu' => $refund->ten_gia_su,
            'soTien' => $refund->so_tien_hoan,
            'ngay' => $refund->ngay_tao,
            'trangThai' => 'Đã hoàn tiền',
            'lyDo' => $refund->ly_do_hoan,
        ]);
    }

    private function safeCsvValue(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value;
    }

    /**
     * Xác nhận thanh toán và mở trạng thái lớp học.
     */
    public function confirmPayment($id)
    {
        DB::transaction(function () use ($id) {
            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(! $thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

            if ($thanhToan->trang_thai !== 'cho_xac_nhan') {
                abort(422, 'Giao dịch này không ở trạng thái chờ xác nhận.');
            }

            DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->update([
                    'trang_thai' => 'da_xac_nhan',
                ]);

            // Chỉ chuyển lớp sang đang dạy khi giao dịch được xác nhận.
            $soLopCapNhat = DB::table('lop_hoc')
                ->where('ma_lop_hoc', $thanhToan->ma_lop_hoc)
                ->where('ma_gia_su_duoc_giao', $thanhToan->ma_gia_su)
                ->where('trang_thai', 'cho_dong_phi')
                ->whereNull('deleted_at')
                ->update([
                    'trang_thai' => 'dang_day',
                ]);

            if ($soLopCapNhat === 0) {
                abort(422, 'Lớp học không hợp lệ hoặc không còn chờ đóng phí.');
            }

            AuditLogger::log(
                'xac_nhan_thanh_toan',
                "ThanhToan #{$id}",
                "Đã xác nhận biên lai cho lớp #{$thanhToan->ma_lop_hoc}.",
            );

        });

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
        $lyDoTuChoi = trim((string) request('ly_do_tu_choi'));
        if ($lyDoTuChoi === '') {
            $lyDoTuChoi = 'Không nêu lý do.';
        }

        DB::transaction(function () use ($id, $lyDoTuChoi) {
            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(! $thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

            if ($thanhToan->trang_thai !== 'cho_xac_nhan') {
                abort(422, 'Giao dịch này không ở trạng thái chờ xác nhận.');
            }

            $updateData = ['trang_thai' => 'that_bai'];
            if (\Illuminate\Support\Facades\Schema::hasColumn('thanh_toan', 'ly_do_tu_choi')) {
                $updateData['ly_do_tu_choi'] = $lyDoTuChoi;
            }
            DB::table('thanh_toan')
                ->where('ma_thanh_toan', $id)
                ->update($updateData);

            AuditLogger::log(
                'tu_choi_bien_lai',
                "ThanhToan #{$id}",
                "Đã từ chối biên lai thanh toán cho lớp #{$thanhToan->ma_lop_hoc}.",
            );

        });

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

            abort_if(! $thanhToan, 404, 'Không tìm thấy giao dịch thanh toán.');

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

            abort_if(! $phieu, 404, 'Không tìm thấy phiếu hoàn phí.');

            if ($phieu->trang_thai !== 'cho_duyet') {
                abort(422, 'Phiếu hoàn phí này đã được xử lý.');
            }

            $thanhToan = DB::table('thanh_toan')
                ->where('ma_thanh_toan', $phieu->ma_thanh_toan)
                ->lockForUpdate()
                ->first();

            abort_if(! $thanhToan, 404, 'Không tìm thấy giao dịch thanh toán gốc.');

            if ($thanhToan->trang_thai !== 'da_xac_nhan') {
                abort(422, 'Chỉ có thể duyệt hoàn phí cho giao dịch đã xác nhận.');
            }

            $soTienDaHoan = DB::table('hoan_phi')
                ->where('ma_thanh_toan', $phieu->ma_thanh_toan)
                ->where('trang_thai', 'da_hoan_tien')
                ->sum('so_tien_hoan');
            $soTienConLai = round((float) $thanhToan->so_tien - (float) $soTienDaHoan, 2);

            if (round((float) $phieu->so_tien_hoan, 2) > $soTienConLai) {
                abort(422, 'Số tiền hoàn vượt quá số tiền còn lại của giao dịch.');
            }

            DB::table('hoan_phi')
                ->where('ma_hoan_phi', $id)
                ->update([
                    'trang_thai' => 'da_hoan_tien',
                ]);
            AuditLogger::log(
            'duyet_hoan_phi',
            "HoanPhi #{$id}",
            "Đã duyệt hoàn phí cho giao dịch #{$phieu->ma_thanh_toan}, số tiền "
                . number_format($phieu->so_tien_hoan, 0, ',', '.') . ' đ.'
        );
        });
        
        return back()->with('success', 'Đã duyệt phiếu hoàn phí.');
    }

    /**
     * Từ chối phiếu hoàn phí.
     */
    public function rejectRefund($id)
    {
        $lyDoTuChoi = trim((string) request('ly_do_tu_choi'));
        if ($lyDoTuChoi === '') {
            $lyDoTuChoi = 'Không nêu lý do.';
        }

        $rejected = DB::transaction(function () use ($id, $lyDoTuChoi) {
            $phieu = DB::table('hoan_phi')
                ->where('ma_hoan_phi', $id)
                ->lockForUpdate()
                ->first();

            abort_if(! $phieu, 404, 'Không tìm thấy phiếu hoàn phí.');

            if ($phieu->trang_thai !== 'cho_duyet') {
                return false;
            }

            $updateData = ['trang_thai' => 'tu_choi'];
            if (\Illuminate\Support\Facades\Schema::hasColumn('hoan_phi', 'ly_do_tu_choi')) {
                $updateData['ly_do_tu_choi'] = $lyDoTuChoi;
            }
            DB::table('hoan_phi')
                ->where('ma_hoan_phi', $id)
                ->update($updateData);

            AuditLogger::log(
                'tu_choi_hoan_phi',
                "HoanPhi #{$id}",
                "Đã từ chối yêu cầu hoàn phí #{$id}.",
            );

            return true;
        });

        if (! $rejected) {
            return back()->with('error', 'Phiếu hoàn phí này đã được xử lý.');
        }
        
        return back()->with('success', 'Đã từ chối phiếu hoàn phí.');
    }
}
