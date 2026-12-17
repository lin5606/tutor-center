<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiLopHoc;
use App\Models\DanhGia;
use App\Models\LopHoc;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Giao diện Đánh giá gia sư: mở form, nếu đã đánh giá thì lấy lại đánh giá cũ
    public function create(int $maLopHoc)
    {
        $lopHoc = $this->findEligibleClass($maLopHoc);
        $danhGiaHienTai = DanhGia::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_phu_huynh', auth()->id())
            ->first();

        return view('parent.review_form', compact('lopHoc', 'danhGiaHienTai'));
    }

    // Lưu đánh giá của phụ huynh
    public function store(Request $request, int $maLopHoc)
    {
        $lopHoc = $this->findEligibleClass($maLopHoc);

        // Bắt buộc chọn từ 1 đến 5 sao, nhận xét có thể bỏ trống
        $validated = $request->validate([
            'so_sao'   => ['required', 'integer', 'between:1,5'],
            'nhan_xet' => ['nullable', 'string', 'max:1000'],
        ], [
            'so_sao.required' => 'Vui lòng chọn số sao đánh giá.',
            'so_sao.between'  => 'Số sao phải nằm trong khoảng từ 1 đến 5.',
            'nhan_xet.max'    => 'Nhận xét không được vượt quá 1000 ký tự.',
        ]);

        // Đã có đánh giá cho lớp này thì cập nhật, chưa có thì tạo mới (tránh bị trùng)
        DanhGia::updateOrCreate(
            [
                'ma_lop_hoc'   => $lopHoc->ma_lop_hoc,
                'ma_phu_huynh' => auth()->id(),
            ],
            [
                'ma_gia_su' => $lopHoc->ma_gia_su_duoc_giao,
                'so_sao'    => $validated['so_sao'],
                'nhan_xet'  => $validated['nhan_xet'] ?? null,
            ]
        );

        return redirect()
            ->route('parent.classes.index')
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá cho gia sư!');
    }

    /**
     * Kiểm tra lớp có hợp lệ để phụ huynh đánh giá hay không
     */
    private function findEligibleClass(int $maLopHoc): LopHoc
    {
        // Chỉ tìm lớp của chính phụ huynh đang đăng nhập, không có thì báo lỗi 404
        $lopHoc = LopHoc::with(['monHoc', 'giaSuDuocGiao'])
            ->where('ma_lop_hoc', $maLopHoc)
            ->where('ma_phu_huynh', auth()->id())
            ->first();

        if (!$lopHoc) {
            abort(404);
        }

        // Chỉ được đánh giá khi lớp đang dạy hoặc đã hoàn thành
        $trangThaiHopLe = [
            TrangThaiLopHoc::DangDay->value,
            TrangThaiLopHoc::HoanThanh->value,
        ];

        $trangThaiHienTai = $lopHoc->trang_thai instanceof TrangThaiLopHoc
            ? $lopHoc->trang_thai->value
            : $lopHoc->trang_thai;

        // Sai trạng thái hoặc chưa có gia sư thì báo lỗi 403
        if (!in_array($trangThaiHienTai, $trangThaiHopLe, true) || !$lopHoc->ma_gia_su_duoc_giao) {
            abort(403, 'Chỉ có thể đánh giá khi lớp đang dạy hoặc đã hoàn thành.');
        }

        return $lopHoc;
    }
}