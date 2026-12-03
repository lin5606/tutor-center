<?php

namespace App\Enums;

enum TrangThaiDuyetHoSo: string
{
    case ChoDuyet = 'cho_duyet';
    case DaDuyet = 'da_duyet';
    case TuChoi = 'tu_choi';

    public function label(): string
    {
        return match ($this) {
            self::ChoDuyet => 'Chờ duyệt',
            self::DaDuyet => 'Đã duyệt',
            self::TuChoi => 'Từ chối',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChoDuyet => 'bg-warning text-dark',
            self::DaDuyet => 'bg-success',
            self::TuChoi => 'bg-danger',
        };
    }
}