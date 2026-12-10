<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonViGia;
use App\Enums\HinhThucDay;
use App\Enums\TrangThaiLopHoc;
use App\Enums\TrangThaiThanhToan;
use App\Enums\TrangThaiUngTuyen;
use App\Http\Controllers\Controller;
use App\Models\DonUngTuyen;
use App\Models\LopHoc;
use App\Models\TaiKhoan;
use App\Models\ThanhToan;
use App\Notifications\SystemNotification;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassManagementController extends Controller
{
    // Danh sách lớp học cần duyệt / ghép
    public function index(Request $request)
    {
        $query = LopHoc::with([
            'phuHuynh',
            'monHoc',
            'giaSuDuocGiao',
            'lichHocs' => fn ($query) => $query->orderBy('thu_trong_tuan')->orderBy('gio_bat_dau'),
            'thanhToans' => fn ($query) => $query
                ->select([
                    'ma_thanh_toan', 'ma_lop_hoc', 'ma_gia_su', 'trang_thai',
                    'anh_bien_lai', 'ma_giao_dich', 'so_tien', 'phuong_thuc',
                ])
                ->orderByDesc('ma_thanh_toan'),
            'donUngTuyens.giaSu.hoSoGiaSu.monHocs',
            'donUngTuyens.giaSu.danhGiasNhanDuoc',
        ]);

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $lopHocs = $query->orderByDesc('ma_lop_hoc')->paginate(10)->withQueryString();

        return view('admin.classes', compact('lopHocs'));
    }

    public function exportCsv(Request $request)
    {
        $query = DB::table('lop_hoc as lh')
            ->leftJoin('mon_hoc as mh', 'lh.ma_mon_hoc', '=', 'mh.ma_mon_hoc')
            ->leftJoin('tai_khoan as ph', 'lh.ma_phu_huynh', '=', 'ph.mataikhoan')
            ->leftJoin('tai_khoan as gs', 'lh.ma_gia_su_duoc_giao', '=', 'gs.mataikhoan')
            ->whereNull('lh.deleted_at')
            ->select(
                'lh.ma_lop_hoc',
                'lh.tieu_de',
                'mh.ten_mon_hoc',
                'lh.khoi_lop',
                'lh.hinh_thuc_day',
                'lh.quan_huyen',
                'ph.ho_ten as ten_phu_huynh',
                'gs.ho_ten as ten_gia_su',
                'lh.muc_gia',
                'lh.don_vi_gia',
                'lh.trang_thai',
                'lh.ngay_tao'
            );

        if ($request->filled('trang_thai')) {
            $query->where('lh.trang_thai', $request->input('trang_thai'));
        }

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Mã lớp',
                'Tên lớp',
                'Môn học',
                'Khối lớp',
                'Hình thức dạy',
                'Quận/Huyện',
                'Phụ huynh',
                'Gia sư được giao',
                'Mức giá',
                'Đơn vị giá',
                'Trạng thái',
                'Ngày tạo',
            ]);

            foreach ($query->orderByDesc('lh.ma_lop_hoc')->cursor() as $lopHoc) {
                fputcsv($output, [
                    '#L'.$lopHoc->ma_lop_hoc,
                    $this->safeCsvValue($lopHoc->tieu_de),
                    $this->safeCsvValue($lopHoc->ten_mon_hoc),
                    $this->safeCsvValue($lopHoc->khoi_lop),
                    HinhThucDay::from($lopHoc->hinh_thuc_day)->label(),
                    $this->safeCsvValue($lopHoc->quan_huyen),
                    $this->safeCsvValue($lopHoc->ten_phu_huynh),
                    $this->safeCsvValue($lopHoc->ten_gia_su),
                    $lopHoc->muc_gia,
                    DonViGia::from($lopHoc->don_vi_gia)->label(),
                    TrangThaiLopHoc::from($lopHoc->trang_thai)->label(),
                    $lopHoc->ngay_tao,
                ]);
            }

            fclose($output);
        }, 'danh-sach-lop-hoc-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printAssignment($id)
    {
        $lopHoc = LopHoc::with([
            'phuHuynh',
            'monHoc',
            'giaSuDuocGiao',
            'lichHocs',
            'thanhToans' => fn ($query) => $query->orderByDesc('ma_thanh_toan'),
        ])->findOrFail($id);

        abort_unless($lopHoc->giaSuDuocGiao, 404, 'Lớp học chưa được giao cho gia sư.');

        return view('admin.print_class_assignment', [
            'lopHoc' => $lopHoc,
            'phieuThu' => $lopHoc->thanhToans->first(),
        ]);
    }

    // Duyệt tin lớp học
    public function approve($id)
    {
        $lopHoc = LopHoc::findOrFail($id);

        if ($lopHoc->trang_thai !== TrangThaiLopHoc::ChoDuyet) {
            return back()->with('error', 'Lớp học không ở trạng thái chờ duyệt.');
        }

        DB::transaction(function () use ($lopHoc) {
            $lopHoc->update(['trang_thai' => TrangThaiLopHoc::DaDang, 'ly_do_tu_choi' => null]);

            AuditLogger::log(
                'duyet_tin_lop',
                "LopHoc #{$lopHoc->ma_lop_hoc}",
                "Đã duyệt tin lớp học \"{$lopHoc->tieu_de}\".",
            );
        });

        $lopHoc->phuHuynh->notify(new SystemNotification(
            "Tin lớp học \"{$lopHoc->tieu_de}\" đã được duyệt và đăng công khai.",
            route('parent.classes.index', [], false),
        ));

        return redirect()->route('admin.classes.index')->with('success', 'Đã duyệt tin lớp học.');
    }

    // Từ chối tin lớp học
    public function reject(Request $request, $id)
    {
        $request->validate(['ly_do_tu_choi' => 'required|string|max:1000'], [
            'ly_do_tu_choi.required' => 'Vui lòng nhập lý do từ chối.',
        ]);

        $lopHoc = LopHoc::findOrFail($id);

        if ($lopHoc->trang_thai !== TrangThaiLopHoc::ChoDuyet) {
            return back()->with('error', 'Lớp học không ở trạng thái chờ duyệt.');
        }

        DB::transaction(function () use ($lopHoc, $request) {
            $lopHoc->update(['trang_thai' => TrangThaiLopHoc::TuChoi, 'ly_do_tu_choi' => $request->ly_do_tu_choi]);

            AuditLogger::log(
                'tu_choi_tin_lop',
                "LopHoc #{$lopHoc->ma_lop_hoc}",
                "Từ chối tin lớp học \"{$lopHoc->tieu_de}\". Lý do: {$request->ly_do_tu_choi}",
            );
        });

        $lopHoc->phuHuynh->notify(new SystemNotification(
            "Tin lớp học \"{$lopHoc->tieu_de}\" đã bị từ chối. Lý do: {$request->ly_do_tu_choi}",
            route('parent.classes.index', [], false),
        ));

        return redirect()->route('admin.classes.index')->with('success', 'Đã từ chối tin lớp học.');
    }

    // Chốt giao lớp cho gia sư + tạo phiếu thu phí nhận lớp
    public function assign(Request $request, $id)
    {
        $validated = $request->validate([
            'ma_gia_su' => 'required|integer|exists:tai_khoan,mataikhoan',
            'so_tien' => 'required|numeric|min:0',
        ]);

        $lopHoc = LopHoc::findOrFail($id);

        if ($lopHoc->trang_thai !== TrangThaiLopHoc::DaDang) {
            return back()->with('error', 'Chỉ có thể ghép lớp đang tìm gia sư.');
        }

        $daUngTuyen = DonUngTuyen::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_gia_su', $validated['ma_gia_su'])
            ->whereIn('trang_thai', [
                TrangThaiUngTuyen::ChoDuyet->value,
                TrangThaiUngTuyen::DuocChon->value,
            ])
            ->exists();

        if (! $daUngTuyen) {
            return back()->with('error', 'Gia sư này chưa có đơn ứng tuyển hợp lệ cho lớp học.');
        }

        $giaSu = TaiKhoan::findOrFail($validated['ma_gia_su']);
        $hanDongPhi = now()->addDays(7);

        DB::transaction(function () use ($lopHoc, $validated, $giaSu, $hanDongPhi) {
            $lopHoc->update([
                'ma_gia_su_duoc_giao' => $validated['ma_gia_su'],
                'trang_thai' => TrangThaiLopHoc::ChoDongPhi,
            ]);

            DonUngTuyen::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
                ->where('ma_gia_su', $validated['ma_gia_su'])
                ->update(['trang_thai' => TrangThaiUngTuyen::DuocChon->value]);

            DonUngTuyen::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
                ->where('ma_gia_su', '!=', $validated['ma_gia_su'])
                ->where('trang_thai', TrangThaiUngTuyen::ChoDuyet->value)
                ->update(['trang_thai' => TrangThaiUngTuyen::TuChoi->value]);

            ThanhToan::create([
                'ma_lop_hoc' => $lopHoc->ma_lop_hoc,
                'ma_gia_su' => $validated['ma_gia_su'],
                'so_tien' => $validated['so_tien'],
                'trang_thai' => TrangThaiThanhToan::ChoThanhToan,
            ]);

            AuditLogger::log(
                'ghep_lop',
                "LopHoc #{$lopHoc->ma_lop_hoc}",
                "Giao lớp \"{$lopHoc->tieu_de}\" cho gia sư #{$validated['ma_gia_su']}; phí nhận lớp "
                    .number_format((float) $validated['so_tien'], 0, ',', '.').' đ.',
            );

            $giaSu->notify(new SystemNotification(
                "Bạn đã được chọn nhận lớp \"{$lopHoc->tieu_de}\". Vui lòng đóng phí nhận lớp trước "
                    .$hanDongPhi->format('d/m/Y H:i').' (trong vòng 7 ngày).',
                route('tutor.payments.index', [], false),
                $hanDongPhi->toIso8601String(),
            ));
        });

        return redirect()->route('admin.classes.index')->with('success', 'Đã ghép lớp thành công!');
    }

    public function complete($id)
    {
        $completed = DB::transaction(function () use ($id) {
            $lopHoc = LopHoc::query()->lockForUpdate()->findOrFail($id);

            if ($lopHoc->trang_thai !== TrangThaiLopHoc::DangDay) {
                return false;
            }

            $lopHoc->trang_thai = TrangThaiLopHoc::HoanThanh;
            $lopHoc->save();

            AuditLogger::log(
                'hoan_thanh_lop',
                "LopHoc #{$lopHoc->ma_lop_hoc}",
                "Đã xác nhận hoàn thành lớp \"{$lopHoc->tieu_de}\".",
            );

            return true;
        });

        if (! $completed) {
            return back()->with('error', 'Chỉ có thể hoàn thành lớp đang dạy.');
        }

        return back()->with('success', 'Đã xác nhận hoàn thành lớp học.');
    }

    private function safeCsvValue(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value;
    }
}
