<?php

namespace App\Http\Controllers;
use App\Http\Mail\ContactMail;
use Illuminate\Http\Request;
use App\Enums\TrangThaiDuyetHoSo;
use App\Enums\TrangThaiLopHoc;
use App\Models\LopHoc;
use App\Models\HoSoGiaSu;
use App\Enums\TrangThaiTaiKhoan;
use App\Models\DanhGia;
use Illuminate\Support\Facades\Mail;
use App\Models\MonHoc;
class HomeController extends Controller
{
    public function index()
    {
        $danhSachLop = LopHoc::query()
            ->select([
                'ma_lop_hoc',
                'ma_mon_hoc',
                'tieu_de',
                'khoi_lop',
                'hinh_thuc_day',
                'quan_huyen',
                'muc_gia',
                'don_vi_gia',
                'trang_thai',
                'ngay_tao',
            ])
            ->with('monHoc')
            ->where('trang_thai', TrangThaiLopHoc::DaDang->value)
            ->orderByDesc('ngay_tao')
            ->take(3)
            ->get();

        $danhSachGiaSu = HoSoGiaSu::with('taiKhoan')
            ->withAvg('danhGias as so_sao', 'so_sao')
            ->withCount('danhGias as so_luot_danh_gia')
            ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet->value)
            ->whereRelation('taiKhoan', 'trang_thai', TrangThaiTaiKhoan::HoatDong->value)
            ->orderByDesc('so_sao')
            ->orderBy('ma_ho_so')
            ->take(3)
            ->get();

        $danhSachDanhGia = DanhGia::with('phuHuynh')
            ->orderByDesc('ma_danh_gia')
            ->take(3)
            ->get();

        // Truyền dữ liệu sang trang chủ
        return view('home.index', compact(
            'danhSachLop',
            'danhSachGiaSu',
            'danhSachDanhGia'
        ));
    }
    public function contact(){
        return view('home.contact');
    }


    
    public function tutors(Request $request)
    {
        // Danh sách môn học dùng cho bộ lọc
        $danhSachMonHoc = MonHoc::orderBy('ten_mon_hoc')->get();

        // Truy vấn hồ sơ gia sư đã được duyệt
        $query = HoSoGiaSu::with([
            'taiKhoan',
            'monHocs',
        ])
        ->whereRelation('taiKhoan', 'trang_thai', TrangThaiTaiKhoan::HoatDong->value)
        ->withAvg('danhGias as diem_danh_gia', 'so_sao')
        ->withCount('danhGias')
        ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet->value);

        // Lọc theo môn học
        if ($request->filled('ma_mon_hoc')) {
            $query->whereHas('monHocs', function ($q) use ($request) {
                $q->whereKey($request->ma_mon_hoc);
            });
        }

        // Tìm theo trường học
        if ($request->filled('truong_hoc')) {
            $query->where(
                'truong_hoc',
                'like',
                '%' . trim($request->truong_hoc) . '%'
            );
        }

        // Lọc theo điểm đánh giá trung bình tối thiểu
        if ($request->filled('diem_danh_gia')) {
            $query->having(
                'diem_danh_gia',
                '>=',
                (float) $request->diem_danh_gia
            );
        }

        // Phân trang: 6 gia sư mỗi trang
        $danhSachGiaSu = $query
            ->orderByDesc('diem_danh_gia')
            ->orderBy('ma_ho_so')
            ->paginate(6)
            ->withQueryString();

        return view('home.tutors', compact(
            'danhSachGiaSu',
            'danhSachMonHoc'
        ));
    }

    public function tutorDetail($id)
    {
        // Lấy hồ sơ gia sư đã được duyệt
        $giaSu = HoSoGiaSu::with([
            'taiKhoan',
            'monHocs',
        ])
            ->withAvg('danhGias as diem_danh_gia', 'so_sao')
            ->withCount('danhGias as so_danh_gia')
            ->where('mataikhoan', $id)
            ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet->value)
            ->whereRelation('taiKhoan', 'trang_thai', TrangThaiTaiKhoan::HoatDong->value)
            ->firstOrFail();

        // Lấy danh sách đánh giá của gia sư
        $danhSachDanhGia = DanhGia::with('phuHuynh')
            ->where('ma_gia_su', $giaSu->mataikhoan)
            ->orderByDesc('ma_danh_gia')
            ->get();

        return view('home.tutor_detail', compact(
            'giaSu',
            'danhSachDanhGia'
        ));
    }
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'ho_ten' => 'required|string|max:100',
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9,10}$/'],
            'email' => 'nullable|email|max:255',
            'doi_tuong' => 'required|in:phu_huynh,gia_su',
            'yeu_cau' => 'required|string|max:2000',
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'email.email' => 'Email không đúng định dạng.',
            'doi_tuong.required' => 'Vui lòng chọn đối tượng.',
            'yeu_cau.required' => 'Vui lòng nhập nội dung yêu cầu.',
        ]);

        try {
            Mail::to(config('mail.from.address'))
                ->send(new ContactMail($validated));

            return back()->with(
                'success',
                'Gửi yêu cầu tư vấn thành công!'
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'error',
                'Gửi yêu cầu tư vấn thất bại! Vui lòng thử lại sau.'
            );
        }
    }
}
