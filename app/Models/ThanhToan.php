<?php

namespace App\Models;
use App\Enums\PhuongThucThanhToan;
use App\Enums\TrangThaiThanhToan;

use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
    protected $table = 'thanh_toan';
    protected $primaryKey = 'ma_thanh_toan';
    public $timestamps = false;
    protected $fillable = [
        'ma_lop_hoc',
        'ma_gia_su',
        'so_tien',
        'phuong_thuc',
        'ma_giao_dich',
        'anh_bien_lai',
        'trang_thai',
        'ly_do_tu_choi',
        'ngay_tao'
    ];
    protected function casts(): array
    {
        return [
            'phuong_thuc' => PhuongThucThanhToan::class,
            'trang_thai' => TrangThaiThanhToan::class,
            'ngay_tao' => 'datetime',
            'so_tien' => 'decimal:2',
        ];
    }

    public function lopHoc(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(LopHoc::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }

    public function giaSu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'ma_gia_su', 'mataikhoan');
    }

    public function hoanPhi(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(HoanPhi::class, 'ma_thanh_toan', 'ma_thanh_toan');
    }

}
