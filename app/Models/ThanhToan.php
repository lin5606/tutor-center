<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\PhuongThucThanhToan;
use App\Enums\TrangThaiThanhToan;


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
        'ngay_tao'
    ];
    protected function casts(): array
    {
        return [
            'phuong_thuc' => PhuongThucThanhToan::class,
            'trang_thai' => TrangThaiThanhToan::class,
        ];
    }

}
