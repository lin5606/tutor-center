<?php

namespace App\Models;

use App\Enums\ThuTrongTuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichHoc extends Model
{
    protected $table = 'lich_hoc';
    protected $primaryKey = 'ma_lich_hoc';
    public $timestamps = false;

    protected $fillable = [
        'ma_lop_hoc',
        'thu_trong_tuan',
        'gio_bat_dau',
        'gio_ket_thuc',
    ];

    protected function casts(): array
    {
        return [
            'thu_trong_tuan' => ThuTrongTuan::class,
        ];
    }

    public function lopHoc(): BelongsTo
    {
        return $this->belongsTo(LopHoc::class, 'ma_lop_hoc', 'ma_lop_hoc');
    }
}