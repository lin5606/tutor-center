<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DanhGia extends Model
{
    protected $table = 'danh_gia';
    protected $primaryKey = 'ma_danh_gia';
    public $timestamps = false;
    protected $fillable = [
        'ma_lop_hoc',
        'ma_phu_huynh',
        'ma_gia_su',
        'so_sao',
        'nhan_xet'
    ];
    public function lopHoc()
    {
        return $this->belongsTo(
            LopHoc::class,
            'ma_lop_hoc',
            'ma_lop_hoc'
        );
    }
    public function phuHuynh()
    {
        return $this->belongsTo(
            TaiKhoan::class,
            'ma_phu_huynh',
            'mataikhoan'
        );
    }
    public function giaSu()
    {
        return $this->belongsTo(
            TaiKhoan::class,
            'ma_gia_su',
            'mataikhoan'
        );
    }
}
