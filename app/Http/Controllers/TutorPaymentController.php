<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiHoanPhi;
use App\Enums\TrangThaiLopHoc;
use App\Enums\TrangThaiThanhToan;
use App\Models\HoanPhi;
use App\Models\LopHoc;
use App\Models\ThanhToan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TutorPaymentController extends Controller
{
    // Giao diện Thanh toán & Hoàn phí của gia sư
    public function index(Request $request)
    {
        $user = $request->user();

        // Lịch sử thanh toán của gia sư, tính thêm số tiền còn có thể hoàn của từng giao dịch
        $lichSuThanhToan = ThanhToan::with(['lopHoc', 'hoanPhi'])
            ->where('ma_gia_su', $user->mataikhoan)
            ->orderByDesc('ngay_tao')
            ->get()
            ->each(function (ThanhToan $thanhToan) {
                // Sửa lỗi null: Thêm ?? collect() để đảm bảo luôn có Collection
                $soTienDaYeuCau = ($thanhToan->hoanPhi ?? collect())
                    ->reject(fn (HoanPhi $hoanPhi) => $hoanPhi->trang_thai === TrangThaiHoanPhi::TuChoi)
                    ->sum(fn (HoanPhi $hoanPhi) => (float) $hoanPhi->so_tien_hoan);

                $thanhToan->setAttribute(
                    'so_tien_con_lai_hoan_phi',
                    max(0, round((float) $thanhToan->so_tien - $soTienDaYeuCau, 2))
                );
            });

        // Các lớp đang chờ gia sư đóng phí, dùng cho form gửi thanh toán
        $lopChoDongPhi = LopHoc::where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->where('trang_thai', TrangThaiLopHoc::ChoDongPhi)
            ->get();

        return view('tutor.payments', compact('lichSuThanhToan', 'lopChoDongPhi'));
    }

    // Gia sư gửi thông tin thanh toán
    public function submitProof(Request $request, $id)
    {
        $request->validate([
            // Trả tiền mặt thì không cần mã giao dịch và ảnh biên lai
            'phuong_thuc' => 'required|in:chuyen_khoan,tien_mat,vi_dien_tu',
            'ma_giao_dich' => 'nullable|required_unless:phuong_thuc,tien_mat|string|max:100',
            'anh_bien_lai' => 'required_unless:phuong_thuc,tien_mat|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        // Lớp phải được giao cho gia sư này và đang chờ đóng phí
        $lopHoc = LopHoc::where('ma_lop_hoc', $id)
            ->where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->where('trang_thai', TrangThaiLopHoc::ChoDongPhi)
            ->firstOrFail();

        // Chỉ nộp được khi giao dịch chưa thanh toán hoặc đã bị từ chối
        $thanhToan = ThanhToan::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_gia_su', $user->mataikhoan)
            ->whereIn('trang_thai', [
                TrangThaiThanhToan::ChoThanhToan,
                TrangThaiThanhToan::ThatBai,
            ])
            ->firstOrFail();

        // Lưu ảnh biên lai vào thư mục bien_lai
        $path = $request->hasFile('anh_bien_lai')
            ? $request->file('anh_bien_lai')->store('bien_lai', 'public')
            : null;

        // Cập nhật giao dịch và chuyển sang trạng thái chờ xác nhận
        $updateData = [
            'phuong_thuc' => $request->phuong_thuc,
            'ma_giao_dich' => $request->phuong_thuc === 'tien_mat'
                ? null
                : $request->ma_giao_dich,
            'anh_bien_lai' => $path,
            'trang_thai' => TrangThaiThanhToan::ChoXacNhan,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('thanh_toan', 'ly_do_tu_choi')) {
            $updateData['ly_do_tu_choi'] = null;
        }
        $thanhToan->update($updateData);

        return redirect()->back()->with('success', 'Đã gửi thông tin thanh toán, vui lòng chờ quản trị viên xác nhận.');
    }

    // Gia sư gửi yêu cầu hoàn phí
    public function requestRefund(Request $request, $id)
    {
        $validated = $request->validate([
            'so_tien_hoan' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'ly_do_hoan' => ['required', 'string', 'max:2000'],
        ], [
            'so_tien_hoan.required' => 'Vui lòng nhập số tiền đề xuất hoàn.',
            'so_tien_hoan.numeric' => 'Số tiền đề xuất phải là số.',
            'so_tien_hoan.min' => 'Số tiền đề xuất phải lớn hơn 0.',
            'so_tien_hoan.max' => 'Số tiền đề xuất vượt quá giới hạn cho phép.',
            'ly_do_hoan.required' => 'Vui lòng nhập lý do yêu cầu hoàn phí.',
        ]);

        $user = $request->user();

        try {
            // Transaction: có lỗi ở bước nào thì hủy toàn bộ
            DB::transaction(function () use ($validated, $user, $id) {
                // lockForUpdate khóa giao dịch để hai yêu cầu gửi cùng lúc không làm sai số tiền
                $thanhToan = DB::table('thanh_toan')
                    ->where('ma_thanh_toan', $id)
                    ->where('ma_gia_su', $user->mataikhoan)
                    ->lockForUpdate()
                    ->first();

                if (!$thanhToan) {
                    throw new \Exception('Không tìm thấy giao dịch thanh toán của bạn.');
                }

                if ($thanhToan->trang_thai !== TrangThaiThanhToan::DaXacNhan->value) {
                    throw new \Exception('Chỉ có thể yêu cầu hoàn phí cho giao dịch đã được xác nhận.');
                }

                // Số tiền còn lại = số tiền đã đóng - các yêu cầu hoàn trước đó (không tính yêu cầu bị từ chối)
                $soTienDaYeuCau = DB::table('hoan_phi')
                    ->where('ma_thanh_toan', $thanhToan->ma_thanh_toan)
                    ->where('trang_thai', '!=', TrangThaiHoanPhi::TuChoi->value)
                    ->sum('so_tien_hoan');
                $soTienConLai = round((float) $thanhToan->so_tien - (float) $soTienDaYeuCau, 2);

                if (round((float) $validated['so_tien_hoan'], 2) > $soTienConLai) {
                    throw new \Exception('Số tiền đề xuất vượt quá số tiền còn lại có thể hoàn.');
                }

                // Tạo yêu cầu hoàn phí ở trạng thái chờ duyệt
                DB::table('hoan_phi')->insert([
                    'ma_thanh_toan' => $thanhToan->ma_thanh_toan,
                    'so_tien_hoan' => $validated['so_tien_hoan'],
                    'ly_do_hoan' => $validated['ly_do_hoan'],
                    'trang_thai' => TrangThaiHoanPhi::ChoDuyet->value,
                    'ngay_tao' => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Đã gửi yêu cầu hoàn phí. Vui lòng chờ quản trị viên xử lý.');
    }
}
