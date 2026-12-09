<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NhatKyHoatDong extends Model
{
    protected $table = 'nhat_ky_hoat_dong';
    protected $primaryKey = 'ma_nhat_ky';
    public $timestamps = false;

    protected $fillable = [
        'mataikhoan',
        'hanh_dong',
        'doi_tuong',
        'mo_ta',
    ];

    protected function casts(): array
    {
        return [
            'ngay_tao' => 'datetime',
        ];
    }

    public function taiKhoan(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'mataikhoan', 'mataikhoan');
    }
}
