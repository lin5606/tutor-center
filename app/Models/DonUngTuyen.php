<?php

namespace App\Models;

use App\Enums\TrangThaiUngTuyen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonUngTuyen extends Model
{
    protected $table = 'don_ung_tuyen';
    protected $primaryKey = 'ma_don_ung_tuyen';
    public $timestamps = false;

    protected $fillable = [
        'ma_lop_hoc',
        'ma_gia_su',
        'loi_nhan',
        'trang_thai',
        'ngay_tao',
    ];

    protected function casts(): array
    {
        return [
            'trang_thai' => TrangThaiUngTuyen::class,
            'ngay_tao' => 'datetime',
        ];
    }

    // Đơn ứng tuyển thuộc về một lớp học
    public function lopHoc(): BelongsTo
    {
        return $this->belongsTo(LopHoc::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }

    // Đơn ứng tuyển thuộc về một gia sư (bảng tai_khoan)
    public function giaSu(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'ma_gia_su', 'mataikhoan');
    }
}