<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VaiTro extends Model
{
    protected $table = 'vai_tro';
    protected $primaryKey = 'ma_vai_tro';
    public $timestamps = false;

    public const QUAN_TRI_VIEN = 'Quản trị viên';
    public const PHU_HUYNH = 'Phụ huynh';
    public const GIA_SU = 'Gia sư';

    // Vai trò người dùng cuối: quyền cố định, không được cấp thêm quyền quản trị
    public const VAI_TRO_NGUOI_DUNG_CUOI = [self::PHU_HUYNH, self::GIA_SU];

    protected $fillable = [
        'ten_vai_tro',
    ];

    public function isQuanTriVien(): bool
    {
        return $this->ten_vai_tro === self::QUAN_TRI_VIEN;
    }

    public function isNguoiDungCuoi(): bool
    {
        return in_array($this->ten_vai_tro, self::VAI_TRO_NGUOI_DUNG_CUOI, true);
    }

    // Chỉ các vai trò quản trị phụ (Kiểm duyệt viên, Kế toán...) mới được tích chọn quyền
    public function coTheChinhQuyen(): bool
    {
        return ! $this->isQuanTriVien() && ! $this->isNguoiDungCuoi();
    }

    public function taiKhoans(): BelongsToMany
    {
        return $this->belongsToMany(TaiKhoan::class, 'tai_khoan_vai_tro', 'ma_vai_tro', 'mataikhoan');
    }

    public function quyenHans(): BelongsToMany
    {
        return $this->belongsToMany(QuyenHan::class, 'vai_tro_quyen_han', 'ma_vai_tro', 'ma_quyen');
    }
}