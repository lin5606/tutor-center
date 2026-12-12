<?php

namespace App\Http\Controllers;

use App\Enums\DonViGia;
use App\Enums\HinhThucDay;
use App\Enums\ThuTrongTuan;
use App\Enums\TrangThaiLopHoc;
use App\Models\LichHoc;
use App\Models\LopHoc;
use App\Models\MonHoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ParentClassController extends Controller
{
    public function index($trangThai = null)
    {
        $query = Auth::user()
    ->lopHocsPhuHuynh()
    ->select('lop_hoc.*')
    ->with(['monHoc', 'giaSuDuocGiao'])
    ->addSelect([
        'da_danh_gia' => \App\Models\DanhGia::query()
            ->select('ma_danh_gia')
            ->whereColumn('danh_gia.ma_lop_hoc', 'lop_hoc.ma_lop_hoc'),
    ]);

        if ($trangThai) {
            $trangThaiDb = str_replace('-', '_', $trangThai);

            $query->where('trang_thai', $trangThaiDb);
        }

        $lopHocs = $query
            ->orderByDesc('ngay_tao')
            ->paginate(10);

        return view('parent.classes_index', compact(
            'lopHocs',
            'trangThai'
        ));
    }

    public function edit($id)
    {
        $lopDangSua = Auth::user()->lopHocsPhuHuynh()
            ->whereNull('ma_gia_su_duoc_giao')
            ->findOrFail($id);

        $monHocs = MonHoc::orderBy('ten_mon_hoc')->get();
        $lichHocs = LichHoc::where('ma_lop_hoc', $id)->get();
        $thuTrongTuans = ThuTrongTuan::cases();

        return view('parent.class_edit', compact(
            'lopDangSua', 'monHocs', 'lichHocs', 'thuTrongTuans'
        ));
    }

    public function update(Request $request, $id)
    {
        // Tìm lớp học thuộc phụ huynh đang đăng nhập
        $lop = Auth::user()
            ->lopHocsPhuHuynh()
            ->whereNull('ma_gia_su_duoc_giao')
            ->findOrFail($id);

        // Kiểm tra dữ liệu
        $validated = $request->validate([
            'tieu_de' => 'required|string|max:200',
            'ma_mon_hoc' => [
                'required',
                Rule::exists('mon_hoc', 'ma_mon_hoc')->whereNull('deleted_at'),
            ],
            'khoi_lop' => 'required|string|max:50',

            'hinh_thuc_day' => ['required', Rule::enum(HinhThucDay::class)],

            'quan_huyen' => 'required_if:hinh_thuc_day,truc_tiep,ca_hai|nullable|string|max:100',
            'dia_chi_rieng_tu' => 'required_if:hinh_thuc_day,truc_tiep,ca_hai|nullable|string|max:255',

            'muc_gia' => 'required|numeric|min:50000',
            'don_vi_gia' => 'required|in:theo_buoi,theo_thang',

            'yeu_cau_them' => 'nullable|string|max:2000',

            // Kiểm tra lịch học
            'lich_hoc' => 'required|array|min:1',
            'lich_hoc.*.thu_trong_tuan' => [
                'required',
                Rule::in(array_column(ThuTrongTuan::cases(), 'value')),
            ],
            'lich_hoc.*.gio_bat_dau' => 'required|date_format:H:i',
            'lich_hoc.*.gio_ket_thuc' => 'required|date_format:H:i|after:lich_hoc.*.gio_bat_dau',

        ], [
            'tieu_de.required' => 'Vui lòng nhập tiêu đề lớp học.',
            'ma_mon_hoc.required' => 'Vui lòng chọn môn học.',
            'khoi_lop.required' => 'Vui lòng nhập khối lớp.',
            'quan_huyen.required_if' => 'Vui lòng nhập Quận/Huyện.',
            'dia_chi_rieng_tu.required_if' => 'Vui lòng nhập địa chỉ nhà cụ thể.',
            'muc_gia.min' => 'Mức học phí tối thiểu là 50.000 VNĐ.',
            'lich_hoc.required' => 'Vui lòng thêm ít nhất một khung giờ.',
            'lich_hoc.*.gio_ket_thuc.after' => 'Giờ kết thúc phải lớn hơn giờ bắt đầu.',
        ]);

        $this->validateScheduleOverlaps($validated['lich_hoc']);

        // Cập nhật lớp học và lịch học cùng lúc
        DB::transaction(function () use ($validated, $lop) {

            $lichHocMoi = $validated['lich_hoc'];

            // Bỏ lịch học khỏi dữ liệu cập nhật bảng lớp
            unset($validated['lich_hoc']);

            // Nếu học trực tuyến thì không cần địa chỉ
            if ($validated['hinh_thuc_day'] == 'truc_tuyen') {
                $validated['quan_huyen'] = null;
                $validated['dia_chi_rieng_tu'] = null;
            }

            // Cập nhật thông tin lớp học
            $lop->update($validated);

            // Xóa lịch học cũ
            LichHoc::where('ma_lop_hoc', $lop->ma_lop_hoc)->delete();

            // Thêm lại lịch học mới
            foreach ($lichHocMoi as $lich) {
                LichHoc::create([
                    'ma_lop_hoc' => $lop->ma_lop_hoc,
                    'thu_trong_tuan' => $lich['thu_trong_tuan'],
                    'gio_bat_dau' => $lich['gio_bat_dau'],
                    'gio_ket_thuc' => $lich['gio_ket_thuc'],
                ]);
            }
        });

        return redirect()
            ->route('parent.classes.index')
            ->with('success', 'Cập nhật lớp học thành công!');
    }


    public function cancel($id)
    {
        DB::transaction(function () use ($id) {
            $lop = Auth::user()->lopHocsPhuHuynh()
                ->whereNull('ma_gia_su_duoc_giao')
                ->whereIn('trang_thai', [
                    TrangThaiLopHoc::ChoDuyet->value,
                    TrangThaiLopHoc::DaDang->value,
                ])
                ->lockForUpdate()
                ->findOrFail($id);

            $lop->trang_thai = TrangThaiLopHoc::DaHuy;
            $lop->save();
            $lop->delete();
        });

        return redirect()->route('parent.classes.index')
            ->with('success', 'Đã hủy và chuyển lớp học vào thùng rác.');
    }

    // Hiển thị form đăng yêu cầu tìm gia sư
    public function create()
    {
        $monHocs = MonHoc::orderBy('ten_mon_hoc')->get();
        $thuTrongTuans = ThuTrongTuan::cases();

        return view('parent.class_create', compact('monHocs', 'thuTrongTuans'));
    }

    // Lưu lớp học mới và danh sách lịch học trong cùng 1 transaction
    public function store(Request $request)
    {
        // 1. Validate dữ liệu lớp học và mảng lịch học
        $validated = $request->validate([
            'tieu_de' => ['required', 'string', 'max:200'],
            'ma_mon_hoc' => ['required', Rule::exists('mon_hoc', 'ma_mon_hoc')->whereNull('deleted_at')],
            'khoi_lop' => ['required', 'string', 'max:50'],
            'hinh_thuc_day' => ['required', Rule::enum(HinhThucDay::class)],
            'quan_huyen' => ['required_if:hinh_thuc_day,truc_tiep,ca_hai', 'nullable', 'string', 'max:100'],
            'dia_chi_rieng_tu' => ['required_if:hinh_thuc_day,truc_tiep,ca_hai', 'nullable', 'string', 'max:255'],
            'muc_gia' => ['required', 'numeric', 'min:50000'],
            'don_vi_gia' => ['required', Rule::in([DonViGia::TheoBuoi->value, DonViGia::TheoThang->value])],
            'yeu_cau_them' => ['nullable', 'string', 'max:2000'],
            'lich_hoc' => ['required', 'array', 'min:1'],
            'lich_hoc.*.thu_trong_tuan' => ['required', Rule::in(array_column(ThuTrongTuan::cases(), 'value'))],
            'lich_hoc.*.gio_bat_dau' => ['required', 'date_format:H:i'],
            'lich_hoc.*.gio_ket_thuc' => ['required', 'date_format:H:i', 'after:lich_hoc.*.gio_bat_dau'],
        ], [
            'tieu_de.required' => 'Vui lòng nhập tiêu đề lớp học.',
            'ma_mon_hoc.required' => 'Vui lòng chọn môn học.',
            'ma_mon_hoc.exists' => 'Môn học đã chọn không tồn tại.',
            'khoi_lop.required' => 'Vui lòng nhập khối lớp / trình độ học viên.',
            'quan_huyen.required_if' => 'Vui lòng nhập Quận/Huyện khi học trực tiếp hoặc cả hai hình thức.',
            'dia_chi_rieng_tu.required_if' => 'Vui lòng nhập địa chỉ nhà cụ thể khi học trực tiếp hoặc cả hai hình thức.',
            'muc_gia.required' => 'Vui lòng nhập mức học phí đề xuất.',
            'muc_gia.min' => 'Mức học phí tối thiểu là 50.000 VNĐ.',
            'lich_hoc.required' => 'Vui lòng thêm ít nhất 1 khung lịch học.',
            'lich_hoc.*.thu_trong_tuan.required' => 'Vui lòng chọn thứ trong tuần.',
            'lich_hoc.*.gio_bat_dau.required' => 'Vui lòng chọn giờ bắt đầu.',
            'lich_hoc.*.gio_ket_thuc.required' => 'Vui lòng chọn giờ kết thúc.',
            'lich_hoc.*.gio_ket_thuc.after' => 'Giờ kết thúc phải lớn hơn giờ bắt đầu.',
        ]);

        // Chặn các khung lịch học bị trùng giờ trong cùng một ngày
        $this->validateScheduleOverlaps($validated['lich_hoc']);

        // 2. Ghi đồng thời vào lop_hoc và lich_hoc trong DB::transaction()
        DB::transaction(function () use ($validated) {
            $isOnline = $validated['hinh_thuc_day'] === HinhThucDay::TrucTuyen->value;

            $lopHoc = LopHoc::create([
                'ma_phu_huynh' => Auth::id(),
                'ma_mon_hoc' => $validated['ma_mon_hoc'],
                'ma_gia_su_duoc_giao' => null,
                'tieu_de' => $validated['tieu_de'],
                'khoi_lop' => $validated['khoi_lop'],
                'hinh_thuc_day' => $validated['hinh_thuc_day'],
                'quan_huyen' => $isOnline ? null : $validated['quan_huyen'],
                'dia_chi_rieng_tu' => $isOnline ? null : $validated['dia_chi_rieng_tu'],
                'muc_gia' => $validated['muc_gia'],
                'don_vi_gia' => $validated['don_vi_gia'],
                'yeu_cau_them' => $validated['yeu_cau_them'] ?? null,
                'trang_thai' => TrangThaiLopHoc::ChoDuyet,
            ]);

            foreach ($validated['lich_hoc'] as $lich) {
                LichHoc::create([
                    'ma_lop_hoc' => $lopHoc->ma_lop_hoc,
                    'thu_trong_tuan' => $lich['thu_trong_tuan'],
                    'gio_bat_dau' => $lich['gio_bat_dau'],
                    'gio_ket_thuc' => $lich['gio_ket_thuc'],
                ]);
            }
        });

        // 3. Chuyển hướng kèm thông báo thành công
        return redirect()
            ->route('parent.classes.create')
            ->with('success', 'Đăng yêu cầu tìm gia sư thành công! Tin đăng đang chờ trung tâm kiểm duyệt.');
    }
    private function validateScheduleOverlaps(array $schedules): void
    {
        usort($schedules, static fn (array $a, array $b) =>
            [$a['thu_trong_tuan'], $a['gio_bat_dau']] <=> [$b['thu_trong_tuan'], $b['gio_bat_dau']]
        );

        $previous = null;

        foreach ($schedules as $schedule) {
            if ($previous !== null
                && $schedule['thu_trong_tuan'] === $previous['thu_trong_tuan']
                && $schedule['gio_bat_dau'] < $previous['gio_ket_thuc']
            ) {
                $day = ThuTrongTuan::from($schedule['thu_trong_tuan'])->label();

                throw ValidationException::withMessages([
                    'lich_hoc' => "Lịch {$day} ({$schedule['gio_bat_dau']}–{$schedule['gio_ket_thuc']}) "
                        ."bị trùng giờ với khung {$previous['gio_bat_dau']}–{$previous['gio_ket_thuc']}.",
                ]);
            }

            $previous = $schedule;
        }
    }
    public function destroy($id)
{
    $soLopDaXoa = Auth::user()->lopHocsPhuHuynh()
        ->where('ma_lop_hoc', $id)
        ->where('trang_thai', TrangThaiLopHoc::ChoDuyet->value)
        ->delete();

    if ($soLopDaXoa === 0) {
        return back()->with(
            'error',
            'Chỉ có thể xóa lớp của bạn khi lớp đang chờ duyệt.'
        );
    }

    return redirect()->route('parent.classes.index')
        ->with('success', 'Đã chuyển lớp học vào thùng rác.');
}
public function trash()
{
    $lopHocs = Auth::user()->lopHocsPhuHuynh()
        ->onlyTrashed()
        ->orderByDesc('deleted_at')
        ->paginate(10);

    return view('parent.classes_trash', compact('lopHocs'));
}

public function restore($id)
{
    DB::transaction(function () use ($id) {
        $lop = Auth::user()->lopHocsPhuHuynh()
            ->onlyTrashed()
            ->lockForUpdate()
            ->findOrFail($id);

        $lop->restore();
    });

    return redirect()->route('parent.classes.index')
        ->with('success', 'Đã khôi phục lớp học.');
}
}
