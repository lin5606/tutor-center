<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Enums\TrangThaiDuyetHoSo;
use App\Models\HoSoGiaSu;
use App\Models\MonHoc;
use Illuminate\Validation\Rule;

class TutorProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $hoSo = $user->hoSoGiaSu;

        if (!$hoSo) {
            $hoSo = new HoSoGiaSu();
        }

        $monHocs = MonHoc::orderBy('ten_mon_hoc')->get();
        $selectedMonHocs = $hoSo->exists
            ? $hoSo->monHocs->pluck('ma_mon_hoc')->toArray()
            : [];

        return view('tutor.profile', compact('hoSo', 'monHocs', 'selectedMonHocs'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $hoSo = $user->hoSoGiaSu;

        $request->validate([
            'truong_hoc'      => 'nullable|string|max:150',
            'chuyen_nganh'    => 'nullable|string|max:100',
            'nam_tot_nghiep'  => 'nullable|integer|min:1950|max:' . (date('Y') + 1),
            'gioi_thieu'      => 'nullable|string',
            'hinh_thuc_day'   => 'required|in:truc_tiep,truc_tuyen,ca_hai',
            'anh_minh_chung'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mon_hocs'        => 'nullable|array',
            'mon_hocs.*'      => Rule::exists('mon_hoc', 'ma_mon_hoc')->whereNull('deleted_at'),
        ]);

        $data = $request->only([
            'truong_hoc', 'chuyen_nganh', 'nam_tot_nghiep', 'gioi_thieu', 'hinh_thuc_day',
        ]);

        // Phải so sánh trước khi ghi đè dữ liệu cũ
        $giuDaDuyet = $hoSo
            && $hoSo->trang_thai_duyet === TrangThaiDuyetHoSo::DaDuyet
            && ! $this->canDuyetLai($request, $hoSo);

        if ($request->hasFile('anh_minh_chung')) {
            if ($hoSo && $hoSo->anh_minh_chung) {
                Storage::disk('public')->delete($hoSo->anh_minh_chung);
            }
            $data['anh_minh_chung'] = $request->file('anh_minh_chung')->store('documents', 'public');
        }

        // Dùng đúng case Enum: ChoDuyet (PascalCase)
        if (! $giuDaDuyet) {
            $data['trang_thai_duyet'] = TrangThaiDuyetHoSo::ChoDuyet;
            $data['ly_do_tu_choi']    = null;
        }

        if ($hoSo) {
            $hoSo->update($data);
        } else {
            $data['mataikhoan'] = $user->mataikhoan;
            $hoSo = HoSoGiaSu::create($data);
        }

        $hoSo->monHocs()->sync($request->input('mon_hocs', []));

        return redirect()->back()->with('success', $giuDaDuyet
            ? 'Đã lưu hồ sơ. Hồ sơ của bạn vẫn ở trạng thái Đã duyệt.'
            : 'Cập nhật hồ sơ thành công! Vui lòng chờ quản trị viên duyệt lại.');
    }

    // Chỉ cần duyệt lại khi đổi nội dung quản trị viên phải kiểm tra; đổi hình thức dạy thì không
    private function canDuyetLai(Request $request, HoSoGiaSu $hoSo): bool
    {
        if ($request->hasFile('anh_minh_chung')) {
            return true;
        }

        // Trình duyệt gửi xuống dòng dạng \r\n nên cần chuẩn hóa trước khi so sánh
        $chuanHoa = fn ($giaTri) => trim(str_replace("\r\n", "\n", (string) $giaTri));

        foreach (['truong_hoc', 'chuyen_nganh', 'nam_tot_nghiep', 'gioi_thieu'] as $cot) {
            if ($chuanHoa($request->input($cot)) !== $chuanHoa($hoSo->$cot)) {
                return true;
            }
        }

        $monCu = $hoSo->monHocs->pluck('ma_mon_hoc')->map(fn ($ma) => (int) $ma)->sort()->values()->all();
        $monMoi = collect($request->input('mon_hocs', []))->map(fn ($ma) => (int) $ma)->unique()->sort()->values()->all();

        return $monCu !== $monMoi;
    }
}
