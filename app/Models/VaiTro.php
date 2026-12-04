<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VaiTro extends Model
{
    protected $table = 'vai_tro';
    protected $primaryKey = 'ma_vai_tro';
    public $timestamps = false;

    protected $fillable = [
        'ten_vai_tro',
    ];

    public function taiKhoans(): BelongsToMany
    {
        return $this->belongsToMany(TaiKhoan::class, 'tai_khoan_vai_tro', 'ma_vai_tro', 'mataikhoan');
    }

    public function quyenHans(): BelongsToMany
    {
        return $this->belongsToMany(QuyenHan::class, 'vai_tro_quyen_han', 'ma_vai_tro', 'ma_quyen');
    }
}