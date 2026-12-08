<?php

namespace App\Models;

use App\Enums\HinhThucDay;
use App\Enums\TrangThaiDuyetHoSo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HoSoGiaSu extends Model
{
    protected $table = 'ho_so_gia_su';
    protected $primaryKey = 'ma_ho_so';
    public $timestamps = false;

    protected $fillable = [
        'mataikhoan',
        'truong_hoc',
        'chuyen_nganh',
        'nam_tot_nghiep',
        'anh_minh_chung',
        'gioi_thieu',
        'hinh_thuc_day',
        'trang_thai_duyet',
        'ly_do_tu_choi',
    ];

    protected function casts(): array
    {
        return [
            'hinh_thuc_day' => HinhThucDay::class,
            'trang_thai_duyet' => TrangThaiDuyetHoSo::class,
            'nam_tot_nghiep' => 'integer',
        ];
    }

    // Quan hệ 1-1 ngược lại với TaiKhoan
    public function taiKhoan(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'mataikhoan', 'mataikhoan');
    }

    // Quan hệ N-N với MonHoc qua bảng trung gian gia_su_mon_hoc
    public function monHocs(): BelongsToMany
    {
        return $this->belongsToMany(MonHoc::class, 'gia_su_mon_hoc', 'ma_ho_so', 'ma_mon_hoc');
    }

    public function danhGias(): HasMany
    {
        return $this->hasMany(DanhGia::class, 'ma_gia_su', 'mataikhoan');
    }
}