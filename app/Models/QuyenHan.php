<?php

namespace App\Models;

use App\Enums\NhomChucNang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class QuyenHan extends Model
{
    public const ADMIN_ONLY_PERMISSIONS = [
        'nguoi_dung.quan_ly',
        'vai_tro.phan_quyen',
    ];

    protected $table = 'quyen_han';
    protected $primaryKey = 'ma_quyen';
    public $timestamps = false;

    protected $fillable = [
        'ten_quyen',
        'nhom_chuc_nang',
    ];

    protected function casts(): array
    {
        return [
            'nhom_chuc_nang' => NhomChucNang::class,
        ];
    }

    public function label(): string
    {
        return match ($this->ten_quyen) {
            'tong_quan.xem' => 'Xem tổng quan',
            'nguoi_dung.quan_ly' => 'Quản lý tài khoản',
            'vai_tro.phan_quyen' => 'Phân quyền vai trò',
            'mon_hoc.quan_ly' => 'Quản lý môn học',
            'gia_su.duyet' => 'Duyệt hồ sơ gia sư',
            'lop_hoc.duyet' => 'Duyệt lớp',
            'lop_hoc.ghep_lop' => 'Ghép lớp',
            'thanh_toan.xac_nhan' => 'Xác nhận thanh toán',
            'hoan_phi.xu_ly' => 'Xử lý hoàn phí',
            default => ucfirst(str_replace(['.', '_'], ' ', $this->ten_quyen)),
        };
    }

    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'vai_tro_quyen_han', 'ma_quyen', 'ma_vai_tro');
    }
}