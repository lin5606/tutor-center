<?php

namespace App\Enums;

enum TrangThaiHoanPhi: string
{
    case ChoDuyet = 'cho_duyet';
    case DaHoanTien = 'da_hoan_tien';
    case TuChoi = 'tu_choi';

    public function label(): string
    {
        return match ($this) {
            self::ChoDuyet => 'Chờ duyệt hoàn',
            self::DaHoanTien => 'Đã hoàn tiền',
            self::TuChoi => 'Từ chối hoàn',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChoDuyet => 'bg-warning text-dark',
            self::DaHoanTien => 'bg-success',
            self::TuChoi => 'bg-danger',
        };
    }
}