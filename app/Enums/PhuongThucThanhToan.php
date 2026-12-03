<?php

namespace App\Enums;

enum PhuongThucThanhToan: string
{
    case ChuyenKhoan = 'chuyen_khoan';
    case TienMat = 'tien_mat';
    case ViDienTu = 'vi_dien_tu';

    public function label(): string
    {
        return match ($this) {
            self::ChuyenKhoan => 'Chuyển khoản ngân hàng',
            self::TienMat => 'Tiền mặt',
            self::ViDienTu => 'Ví điện tử',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChuyenKhoan => 'bg-primary',
            self::TienMat => 'bg-success',
            self::ViDienTu => 'bg-info text-dark',
        };
    }
}