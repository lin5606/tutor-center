<?php

namespace App\Enums;

enum NhomChucNang: string
{
    case TongQuan = 'tong_quan';
    case NguoiDung = 'nguoi_dung';
    case VaiTro = 'vai_tro';
    case MonHoc = 'mon_hoc';
    case GiaSu = 'gia_su';
    case LopHoc = 'lop_hoc';
    case ThanhToan = 'thanh_toan';
    case HoanPhi = 'hoan_phi';

    public function label(): string
    {
        return match ($this) {
            self::TongQuan => 'Tổng quan',
            self::NguoiDung => 'Người dùng',
            self::VaiTro => 'Vai trò và phân quyền',
            self::MonHoc => 'Môn học',
            self::GiaSu => 'Hồ sơ gia sư',
            self::LopHoc => 'Lớp học và ghép lớp',
            self::ThanhToan => 'Thanh toán',
            self::HoanPhi => 'Hoàn phí',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::TongQuan => 'bg-primary',
            self::NguoiDung => 'bg-info text-dark',
            self::VaiTro => 'bg-secondary',
            self::MonHoc => 'bg-success',
            self::GiaSu => 'bg-warning text-dark',
            self::LopHoc => 'bg-primary',
            self::ThanhToan => 'bg-success',
            self::HoanPhi => 'bg-danger',
        };
    }
}