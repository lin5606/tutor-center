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
    public function index(Request $request)
    {
        $user = $request->user();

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

        $lopChoDongPhi = LopHoc::where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->where('trang_thai', TrangThaiLopHoc::ChoDongPhi)
            ->get();

        return view('tutor.payments', compact('lichSuThanhToan', 'lopChoDongPhi'));
    }

    public function submitProof(Request $request, $id)
    {
        // 1. Validate: Nếu là tiền mặt thì KHÔNG bắt buộc mã giao dịch và biên lai
        $request->validate([
            'phuong_thuc' => 'required|in:chuyen_khoan,tien_mat,vi_dien_tu',
            'ma_giao_dich' => 'required_unless:phuong_thuc,tien_mat|string|max:100',
            'anh_bien_lai' => 'required_unless:phuong_thuc,tien_mat|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        // 2. Tìm lớp học được giao cho gia sư và đang ở trạng thái Chờ đóng phí
        $lopHoc = LopHoc::where('ma_lop_hoc', $id)
            ->where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->where('trang_thai', TrangThaiLopHoc::ChoDongPhi)
            ->firstOrFail();

        // 3. Tìm phiếu thanh toán đã có sẵn của lớp này (do Admin tạo khi ghép lớp)
        $thanhToan = ThanhToan::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_gia_su', $user->mataikhoan)
            ->whereIn('trang_thai', [
                TrangThaiThanhToan::ChoThanhToan,
                TrangThaiThanhToan::ThatBai,
            ])
            ->firstOrFail();

        // 4. Xử lý upload ảnh (Nếu có)
        $path = null;
        if ($request->hasFile('anh_bien_lai')) {
            $path = $request->file('anh_bien_lai')->store('bien_lai', 'public');
        }

        // 5. CHỈ UPDATE phiếu thanh toán đã có, KHÔNG create()
        $thanhToan->update([
            'phuong_thuc' => $request->phuong_thuc,
            'ma_giao_dich' => $request->ma_giao_dich, // Có thể null nếu là tiền mặt
            'anh_bien_lai' => $path, // Có thể null nếu là tiền mặt
            'trang_thai' => TrangThaiThanhToan::ChoXacNhan,
        ]);

        return redirect()->back()->with('success', 'Đã gửi thông tin thanh toán, vui lòng chờ quản trị viên xác nhận.');
    }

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
            DB::transaction(function () use ($validated, $user, $id) {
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

                $soTienDaYeuCau = DB::table('hoan_phi')
                    ->where('ma_thanh_toan', $thanhToan->ma_thanh_toan)
                    ->where('trang_thai', '!=', TrangThaiHoanPhi::TuChoi->value)
                    ->sum('so_tien_hoan');
                $soTienConLai = round((float) $thanhToan->so_tien - (float) $soTienDaYeuCau, 2);

                if (round((float) $validated['so_tien_hoan'], 2) > $soTienConLai) {
                    throw new \Exception('Số tiền đề xuất vượt quá số tiền còn lại có thể hoàn.');
                }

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
