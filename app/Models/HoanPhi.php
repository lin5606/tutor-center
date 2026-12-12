<?php

namespace App\Models;

use App\Enums\TrangThaiHoanPhi;
use Illuminate\Database\Eloquent\Model;

class HoanPhi extends Model
{
    protected $table = 'hoan_phi';
    protected $primaryKey = 'ma_hoan_phi';
    public $timestamps = false;
    protected $fillable = [
        'ma_thanh_toan',
        'so_tien_hoan',
        'ly_do_hoan',
        'trang_thai',
        'ly_do_tu_choi',
        'ngay_tao'
    ];
    protected function casts(): array
    {
        return [
            'trang_thai' => TrangThaiHoanPhi::class,
        ];
    }
}
