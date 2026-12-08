<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiDuyetHoSo;
use App\Models\LopHoc;
use App\Models\HoSoGiaSu;
use App\Models\DanhGia;
use Illuminate\Http\Request;
use App\Models\MonHoc;
class HomeController extends Controller
{
    public function index()
    {
        // // Lấy 6 lớp học mới nhất
        // $danhSachLop = LopHoc::latest()
        //     ->take(6)
        //     ->get();

        // // Lấy 6 gia sư nổi bật
        // $danhSachGiaSu = HoSoGiaSu::take(6)->get();

        // // Lấy 6 đánh giá mới nhất
        // $danhSachDanhGia = DanhGia::latest()
        //     ->take(6)
        //     ->get();
        // 3 lớp học mới nhất
         $danhSachLop = collect([
            [
                'ma_lop_hoc' => 1,
                'tieu_de' => 'Tìm gia sư Toán lớp 9',
                'khoi_lop' => 'Lớp 9',
                'hinh_thuc_day' => 'truc_tiep',
                'quan_huyen' => 'Cầu Giấy',
                'muc_gia' => 200000,
                'don_vi_gia' => 'theo_buoi',
                'monHoc' => [
                    'ten_mon_hoc' => 'Toán học',
                ],
            ],
            [
                'ma_lop_hoc' => 2,
                'tieu_de' => 'Tìm gia sư Tiếng Anh cơ bản',
                'khoi_lop' => 'Lớp 8',
                'hinh_thuc_day' => 'truc_tuyen',
                'quan_huyen' => null,
                'muc_gia' => 150000,
                'don_vi_gia' => 'theo_buoi',
                'monHoc' => [
                    'ten_mon_hoc' => 'Tiếng Anh',
                ],
            ],
            [
                'ma_lop_hoc' => 3,
                'tieu_de' => 'Tìm gia sư Ngữ văn lớp 7',
                'khoi_lop' => 'Lớp 7',
                'hinh_thuc_day' => 'truc_tiep',
                'quan_huyen' => 'Đống Đa',
                'muc_gia' => 180000,
                'don_vi_gia' => 'theo_buoi',
                'monHoc' => [
                    'ten_mon_hoc' => 'Ngữ văn',
                ],
            ],
        ]);

        // Dữ liệu mẫu gia sư
        $danhSachGiaSu = collect([
            [
                'ma_ho_so' => 1,
                'truong_hoc' => 'Đại học Bách khoa Hà Nội',
                'chuyen_nganh' => 'Toán học',
                'nam_tot_nghiep' => 2024,
                'gioi_thieu' => 'Có kinh nghiệm giảng dạy Toán, nhiệt tình và tận tâm.',
                'taiKhoan' => [
                    'ho_ten' => 'Nguyễn Minh Tuấn',
                ],
            ],
            [
                'ma_ho_so' => 2,
                'truong_hoc' => 'Đại học Ngoại ngữ',
                'chuyen_nganh' => 'Tiếng Anh',
                'nam_tot_nghiep' => 2023,
                'gioi_thieu' => 'Có phương pháp giảng dạy dễ hiểu, chú trọng thực hành.',
                'taiKhoan' => [
                    'ho_ten' => 'Trần Minh Anh',
                ],
            ],
            [
                'ma_ho_so' => 3,
                'truong_hoc' => 'Đại học Sư phạm Hà Nội',
                'chuyen_nganh' => 'Ngữ văn',
                'nam_tot_nghiep' => 2022,
                'gioi_thieu' => 'Tận tâm, có kinh nghiệm ôn tập và bồi dưỡng học sinh.',
                'taiKhoan' => [
                    'ho_ten' => 'Lê Thu Hà',
                ],
            ],
        ]);

        // Dữ liệu mẫu đánh giá
        $danhSachDanhGia = collect([
            [
                'ma_danh_gia' => 1,
                'so_sao' => 5,
                'nhan_xet' => 'Gia sư nhiệt tình, giảng bài dễ hiểu và có trách nhiệm.',
                'phuHuynh' => [
                    'ho_ten' => 'Trần Thu Hương',
                ],
            ],
            [
                'ma_danh_gia' => 2,
                'so_sao' => 5,
                'nhan_xet' => 'Phương pháp giảng dạy phù hợp, con tôi tiến bộ rõ rệt.',
                'phuHuynh' => [
                    'ho_ten' => 'Nguyễn Thị Lan',
                ],
            ],
            [
                'ma_danh_gia' => 3,
                'so_sao' => 4,
                'nhan_xet' => 'Gia sư tận tâm, giải thích kiến thức rất cặn kẽ.',
                'phuHuynh' => [
                    'ho_ten' => 'Phạm Minh Trang',
                ],
            ],
        ]);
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


}
