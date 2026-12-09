<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $danhSachMonHoc = DB::table('mon_hoc')
            ->orderBy('ma_mon_hoc')
            ->paginate(10);

        return view('admin.subjects', compact('danhSachMonHoc'));
    }

    public function store(Request $request)
    {
        $request->validate([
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

        DB::table('mon_hoc')->insert([
            'ten_mon_hoc' => trim($request->ten_mon_hoc),
            'mo_ta' => $request->mo_ta,
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Thêm môn học thành công!');
    }

    public function update(Request $request, $id)
    {
        $monHoc = DB::table('mon_hoc')
            ->where('ma_mon_hoc', $id)
            ->first();

        if (!$monHoc) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không tìm thấy môn học.');
        }

        $request->validate([
            'ten_mon_hoc' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mon_hoc', 'ten_mon_hoc')
                    ->ignore($id, 'ma_mon_hoc'),
            ],
            'mo_ta' => ['nullable', 'string', 'max:2000'],
        ], [
            'ten_mon_hoc.required' => 'Vui lòng nhập tên môn học.',
            'ten_mon_hoc.max' => 'Tên môn học không được vượt quá 100 ký tự.',
            'ten_mon_hoc.unique' => 'Tên môn học này đã tồn tại.',
            'mo_ta.max' => 'Mô tả môn học không được vượt quá 2.000 ký tự.',
        ]);

        DB::table('mon_hoc')
            ->where('ma_mon_hoc', $id)
            ->update([
                'ten_mon_hoc' => trim($request->ten_mon_hoc),
                'mo_ta' => $request->mo_ta,
            ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Cập nhật môn học thành công!');
    }

    public function destroy($id)
    {
        $monHoc = DB::table('mon_hoc')
            ->where('ma_mon_hoc', $id)
            ->first();

        if (!$monHoc) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Không tìm thấy môn học.');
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

            return redirect()->route('admin.subjects.index')
                ->with(
                    'error',
                    'Không thể xóa môn học "' . $monHoc->ten_mon_hoc .
                    '" vì đang được sử dụng bởi ' . implode(' và ', $lyDo) . '.'
                );
        }

        DB::table('mon_hoc')
            ->where('ma_mon_hoc', $id)
            ->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Xóa môn học thành công!');
    }
}
