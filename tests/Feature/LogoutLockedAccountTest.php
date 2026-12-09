<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\TaiKhoan;
use Tests\TestCase;

class LogoutLockedAccountTest extends TestCase
{
    public function test_locked_account_is_logged_out_and_redirected_to_login(): void
    {
        $taiKhoan = new TaiKhoan();
        $taiKhoan->setAttribute('mataikhoan', 1);
        $taiKhoan->setAttribute('trang_thai', TrangThaiTaiKhoan::BiKhoa);

        $response = $this->actingAs($taiKhoan)->get(route('account.switch'));

        $response->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ trung tâm để được hỗ trợ.');

        $this->assertGuest();
    }

    public function test_active_account_remains_authenticated(): void
    {
        $taiKhoan = new TaiKhoan();
        $taiKhoan->setAttribute('mataikhoan', 1);
        $taiKhoan->setAttribute('trang_thai', TrangThaiTaiKhoan::HoatDong);

        $response = $this->actingAs($taiKhoan)->get(route('account.switch'));

        $response->assertOk();
        $this->assertAuthenticatedAs($taiKhoan);
    }
}
