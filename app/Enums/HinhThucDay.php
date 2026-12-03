<?php

namespace App\Enums;

enum HinhThucDay: string
{
    case TrucTiep = 'truc_tiep';
    case TrucTuyen = 'truc_tuyen';
    case CaHai = 'ca_hai';

    public function label(): string
    {
        return match ($this) {
            self::TrucTiep => 'Trực tiếp tại nhà',
            self::TrucTuyen => 'Trực tuyến',
            self::CaHai => 'Cả trực tiếp và trực tuyến',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::TrucTiep => 'bg-primary',
            self::TrucTuyen => 'bg-info text-dark',
            self::CaHai => 'bg-success',
        };
    }
}