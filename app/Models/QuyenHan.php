<?php

namespace App\Models;

use App\Enums\NhomChucNang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class QuyenHan extends Model
{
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

    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'vai_tro_quyen_han', 'ma_quyen', 'ma_vai_tro');
    }
}