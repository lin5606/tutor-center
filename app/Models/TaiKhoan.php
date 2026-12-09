<?php

namespace App\Models;

use App\Enums\TrangThaiTaiKhoan;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaiKhoan extends Authenticatable
{
    use Notifiable, SoftDeletes;

    public const ADMIN_PANEL_PERMISSIONS = [
        'tong_quan.xem',
        'gia_su.duyet',
        'mon_hoc.quan_ly',
        'lop_hoc.duyet',
        'lop_hoc.ghep_lop',
        'thanh_toan.xac_nhan',
        'hoan_phi.xu_ly',
    ];

    protected $table = 'tai_khoan';
    protected $primaryKey = 'mataikhoan';
    public $timestamps = false;

    protected $fillable = [
        'ho_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'anh_dai_dien',
        'trang_thai',
        'ngay_tao',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'trang_thai' => TrangThaiTaiKhoan::class,
            'ngay_tao' => 'datetime',
        ];
    }

    // Chỉ định cột mật khẩu tiếng Việt cho hệ thống Auth của Laravel
    public function getAuthPassword(): string
    {
        return $this->mat_khau;
    }

    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'tai_khoan_vai_tro', 'mataikhoan', 'ma_vai_tro');
    }

    public function hoSoGiaSu(): HasOne
    {
        return $this->hasOne(HoSoGiaSu::class, 'mataikhoan', 'mataikhoan');
    }

    public function lopHocsPhuHuynh(): HasMany
    {
        return $this->hasMany(LopHoc::class, 'ma_phu_huynh', 'mataikhoan');
    }

    public function hasRole(string $tenVaiTro): bool
    {
        return $this->vaiTros()->where('ten_vai_tro', $tenVaiTro)->exists();
    }
    public function danhGiasNhanDuoc(): HasMany
{
    return $this->hasMany(
        DanhGia::class,
        'ma_gia_su',
        'mataikhoan'
    );
}

    public function hasPermission(string $tenQuyen): bool
    {
        if ($this->hasRole('Quản trị viên')) {
            return true;
        }

        return $this->vaiTros()
            ->whereHas('quyenHans', fn ($q) => $q->where('ten_quyen', $tenQuyen))
            ->exists();
    }

    public function hasAnyPermission(array $tenQuyens): bool
    {
        if ($this->hasRole('Quản trị viên')) {
            return true;
        }

        if ($tenQuyens === []) {
            return false;
        }

        return $this->vaiTros()
            ->whereHas('quyenHans', fn ($q) => $q->whereIn('ten_quyen', $tenQuyens))
            ->exists();
    }

    public function canAccessAdminPanel(): bool
    {
        if ($this->hasRole('Quản trị viên')) {
            return true;
        }

        $hasManagerRole = $this->vaiTros()
            ->whereNotIn('ten_vai_tro', ['Gia sư', 'Phụ huynh'])
            ->exists();

        return $hasManagerRole && $this->hasAnyPermission(self::ADMIN_PANEL_PERMISSIONS);
    }
}