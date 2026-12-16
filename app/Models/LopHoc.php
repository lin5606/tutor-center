<?php

namespace App\Models;

use App\Enums\DonViGia;
use App\Enums\HinhThucDay;
use App\Enums\TrangThaiLopHoc;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class LopHoc extends Model
{
    use SoftDeletes;

    protected $table = 'lop_hoc';

    protected $primaryKey = 'ma_lop_hoc';

    public $timestamps = false;

    protected $fillable = [
        'ma_phu_huynh',
        'ma_mon_hoc',
        'ma_gia_su_duoc_giao',
        'tieu_de',
        'khoi_lop',
        'hinh_thuc_day',
        'quan_huyen',
        'dia_chi_rieng_tu',
        'muc_gia',
        'don_vi_gia',
        'yeu_cau_them',
        'trang_thai',
        'ly_do_tu_choi',
        'ngay_tao',
    ];

    protected function casts(): array
    {
        return [
            'hinh_thuc_day' => HinhThucDay::class,
            'don_vi_gia' => DonViGia::class,
            'trang_thai' => TrangThaiLopHoc::class,
            'muc_gia' => 'decimal:2',
            'ngay_tao' => 'datetime',
        ];
    }

    // Gia sư chỉ được xem trang thông tin lớp (có địa chỉ, SĐT phụ huynh) khi được giao lớp và phí nhận lớp đã được xác nhận
    public function choPhepXemThongTin(TaiKhoan $giaSu): bool
    {
        return (int) $this->ma_gia_su_duoc_giao === (int) $giaSu->mataikhoan
            && in_array($this->trang_thai, [TrangThaiLopHoc::DangDay, TrangThaiLopHoc::HoanThanh], true);
    }

    public function phuHuynh(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'ma_phu_huynh', 'mataikhoan');
    }

    public function monHoc(): BelongsTo
    {
        return $this->belongsTo(MonHoc::class, 'ma_mon_hoc', 'ma_mon_hoc');
    }

    public function giaSuDuocGiao(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'ma_gia_su_duoc_giao', 'mataikhoan');
    }

    public function lichHocs(): HasMany
    {
        return $this->hasMany(LichHoc::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }

    public function donUngTuyens(): HasMany
    {
        return $this->hasMany(DonUngTuyen::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }

    public function thanhToans(): HasMany
    {
        return $this->hasMany(ThanhToan::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }

    public function danhGia(): HasOne
    {
        return $this->hasOne(DanhGia::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }
}
