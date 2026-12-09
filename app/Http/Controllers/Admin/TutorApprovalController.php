<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HoSoGiaSu;
use App\Notifications\SystemNotification;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TutorApprovalController extends Controller
{
    // Hiển thị danh sách hồ sơ gia sư
    public function index(Request $request)
    {
        $query = HoSoGiaSu::with([
            'taiKhoan',
            'monHocs'
        ]);

        // Lọc theo trạng thái
        if ($request->filled('trang_thai')) {
            $request->validate([
                'trang_thai' => 'in:cho_duyet,da_duyet,tu_choi'
            ]);

            $query->where(
                'trang_thai_duyet',
                $request->trang_thai
            );
        }

        // Tìm kiếm theo tên hoặc email
        if ($request->filled('tu_khoa')) {
            $tuKhoa = $request->tu_khoa;

            $query->whereHas('taiKhoan', function ($q) use ($tuKhoa) {
                $q->where('ho_ten', 'like', "%{$tuKhoa}%")
                  ->orWhere('email', 'like', "%{$tuKhoa}%");
            });
        }

        $hoSoGiaSus = $query
            ->orderByRaw("
                CASE trang_thai_duyet
                    WHEN 'cho_duyet' THEN 1
                    WHEN 'da_duyet' THEN 2
                    WHEN 'tu_choi' THEN 3
                END
            ")
            ->orderByDesc('ma_ho_so')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tutors', compact('hoSoGiaSus'));
    }

    // Duyệt hồ sơ gia sư
    public function approve($id)
    {
        $hoSo = HoSoGiaSu::findOrFail($id);

        if ($hoSo->trang_thai_duyet->value !== 'cho_duyet') {
            return back()->with(
                'error',
                'Hồ sơ này không còn ở trạng thái chờ duyệt.'
            );
        }

        DB::transaction(function () use ($hoSo) {
            $hoSo->update([
                'trang_thai_duyet' => 'da_duyet',
                'ly_do_tu_choi' => null
            ]);

            AuditLogger::log(
                'duyet_ho_so',
                "HoSoGiaSu #{$hoSo->ma_ho_so}",
                "Đã duyệt hồ sơ gia sư cho tài khoản #{$hoSo->mataikhoan}.",
            );
        });

        $hoSo->taiKhoan->notify(new SystemNotification(
            'Hồ sơ gia sư của bạn đã được duyệt.',
            route('tutor.profile.edit', [], false),
        ));

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', 'Đã duyệt hồ sơ gia sư thành công!');
    }

    // Từ chối hồ sơ gia sư
    public function reject(Request $request, $id)
    {
        $request->validate([
            'ly_do_tu_choi' => 'required|string|max:1000'
        ], [
            'ly_do_tu_choi.required' => 'Vui lòng nhập lý do từ chối.',
            'ly_do_tu_choi.max' => 'Lý do từ chối không được quá 1000 ký tự.'
        ]);

        $hoSo = HoSoGiaSu::findOrFail($id);

        if ($hoSo->trang_thai_duyet->value !== 'cho_duyet') {
            return back()->with(
                'error',
                'Hồ sơ này không còn ở trạng thái chờ duyệt.'
            );
        }

        DB::transaction(function () use ($hoSo, $request) {
            $hoSo->update([
                'trang_thai_duyet' => 'tu_choi',
                'ly_do_tu_choi' => $request->ly_do_tu_choi
            ]);

            AuditLogger::log(
                'tu_choi_ho_so',
                "HoSoGiaSu #{$hoSo->ma_ho_so}",
                "Từ chối hồ sơ gia sư cho tài khoản #{$hoSo->mataikhoan}. Lý do: {$request->ly_do_tu_choi}",
            );
        });

        $hoSo->taiKhoan->notify(new SystemNotification(
            'Hồ sơ gia sư của bạn đã bị từ chối. Lý do: ' . $request->ly_do_tu_choi,
            route('tutor.profile.edit', [], false),
        ));

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', 'Đã từ chối hồ sơ gia sư!');
    }
}
