<?php

namespace App\Enums;

enum TrangThaiLopHoc: string
{
    case ChoDuyet = 'cho_duyet';
    case DaDang = 'da_dang';
    case ChoDongPhi = 'cho_dong_phi';
    case DangDay = 'dang_day';
    case HoanThanh = 'hoan_thanh';
    case TuChoi = 'tu_choi';
    case DaHuy = 'da_huy';

    public function label(): string
    {
        return match ($this) {
            self::ChoDuyet => 'Chờ duyệt',
            self::DaDang => 'Đang tìm gia sư',
            self::ChoDongPhi => 'Chờ đóng phí',
            self::DangDay => 'Đang dạy',
            self::HoanThanh => 'Hoàn thành',
            self::TuChoi => 'Từ chối',
            self::DaHuy => 'Đã hủy',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChoDuyet => 'bg-warning text-dark',
            self::DaDang => 'bg-primary',
            self::ChoDongPhi => 'bg-info text-dark',
            self::DangDay => 'bg-success',
            self::HoanThanh => 'bg-secondary',
            self::TuChoi => 'bg-danger',
            self::DaHuy => 'bg-dark',
        };
    }
}