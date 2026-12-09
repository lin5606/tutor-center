<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MonHoc extends Model
{
    use SoftDeletes;

    protected $table = 'mon_hoc';

    protected $primaryKey = 'ma_mon_hoc';

    public $timestamps = false;

    protected $fillable = [
        'ten_mon_hoc',
        'mo_ta',
    ];

    public function hoSoGiaSus()
    {
        return $this->belongsToMany(
            HoSoGiaSu::class,
            'gia_su_mon_hoc',
            'ma_mon_hoc',
            'ma_ho_so'
        );
    }

    public function lopHocs()
    {
        return $this->hasMany(
            LopHoc::class,
            'ma_mon_hoc',
            'ma_mon_hoc'
        );
    }
}
