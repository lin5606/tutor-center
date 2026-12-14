<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonHoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $danhSachMonHoc = MonHoc::query()
            ->orderBy('ma_mon_hoc')
            ->paginate(10);

        $danhSachMonHocDaXoa = MonHoc::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'trash_page')
            ->appends(['tab' => 'trash']);

        return view('admin.subjects', compact('danhSachMonHoc', 'danhSachMonHocDaXoa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_mon_hoc' => [
                'required',
                'string',
                'max:100',
                'unique:mon_hoc,ten_mon_hoc',
            ],
            'mo_ta' => ['nullable', 'string', 'max:2000'],
        ], [
            'ten_mon_hoc.required' => 'Vui lòng nhập tên môn học.',
            'ten_mon_hoc.max' => 'Tên môn học không được vượt quá 100 ký tự.',
            'ten_mon_hoc.unique' => 'Môn học này đã tồn tại.',
            'mo_ta.max' => 'Mô tả môn học không được vượt quá 2.000 ký tự.',
        ]);

        MonHoc::create([
            'ten_mon_hoc' => trim($validated['ten_mon_hoc']),
            'mo_ta' => $validated['mo_ta'] ?? null,
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Thêm môn học thành công.');
    }

    public function update(Request $request, $id)
    {
        $monHoc = MonHoc::find($id);
        if (! $monHoc) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không tìm thấy môn học.');
        }

        $validated = $request->validate([
            'ten_mon_hoc' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mon_hoc', 'ten_mon_hoc')->ignore($id, 'ma_mon_hoc'),
            ],
            'mo_ta' => ['nullable', 'string', 'max:2000'],
        ], [
            'ten_mon_hoc.required' => 'Vui lòng nhập tên môn học.',
            'ten_mon_hoc.max' => 'Tên môn học không được vượt quá 100 ký tự.',
            'ten_mon_hoc.unique' => 'Tên môn học này đã tồn tại.',
            'mo_ta.max' => 'Mô tả môn học không được vượt quá 2.000 ký tự.',
        ]);

        $monHoc->update([
            'ten_mon_hoc' => trim($validated['ten_mon_hoc']),
            'mo_ta' => $validated['mo_ta'] ?? null,
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Cập nhật môn học thành công.');
    }

    public function destroy($id)
    {
        $monHoc = MonHoc::find($id);

        if (! $monHoc) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không tìm thấy môn học.');
        }

        if ($monHoc->lopHocs()->withTrashed()->exists()) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không thể chuyển môn học vào thùng rác vì vẫn còn lớp học sử dụng môn này.');
        }

        if ($monHoc->hoSoGiaSus()->exists()) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không thể chuyển môn học vào thùng rác vì vẫn còn gia sư đăng ký dạy môn này.');
        }

        $monHoc->delete();

        return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
            ->with('success', 'Đã chuyển môn học vào thùng rác.');
    }

    public function restore($id)
    {
        $monHoc = MonHoc::onlyTrashed()->find($id);
        if (! $monHoc) {
            return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
                ->with('error', 'Không tìm thấy môn học trong thùng rác.');
        }

        $monHoc->restore();

        return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
            ->with('success', 'Đã khôi phục môn học.');
    }

    public function forceDelete($id)
    {
        $monHoc = MonHoc::onlyTrashed()->find($id);
        if (! $monHoc) {
            return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
                ->with('error', 'Không tìm thấy môn học trong thùng rác.');
        }

        $soLopHoc = DB::table('lop_hoc')
            ->where('ma_mon_hoc', $id)
            ->count();
        $soGiaSu = DB::table('gia_su_mon_hoc')
            ->where('ma_mon_hoc', $id)
            ->count();

        if ($soLopHoc > 0 || $soGiaSu > 0) {
            $lyDo = [];

            if ($soLopHoc > 0) {
                $lyDo[] = "{$soLopHoc} lớp học";
            }
            if ($soGiaSu > 0) {
                $lyDo[] = "{$soGiaSu} gia sư";
            }

            return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
                ->with(
                    'error',
                    'Không thể xóa vĩnh viễn môn học "'.$monHoc->ten_mon_hoc
                    .'" vì đang được sử dụng bởi '.implode(' và ', $lyDo).'.'
                );
        }

        $monHoc->forceDelete();

        return redirect()->route('admin.subjects.index', ['tab' => 'trash'])
            ->with('success', 'Đã xóa vĩnh viễn môn học.');
    }
}
