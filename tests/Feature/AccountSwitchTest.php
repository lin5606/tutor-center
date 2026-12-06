<?php

namespace Tests\Feature;

use App\Models\TaiKhoan;
use Tests\TestCase;

class AccountSwitchTest extends TestCase
{
    public function test_opening_account_switch_confirmation_keeps_the_user_authenticated(): void
    {
        $taiKhoan = new TaiKhoan();
        $taiKhoan->setAttribute('mataikhoan', 1);
        $taiKhoan->setAttribute('ho_ten', 'Admin');

        $response = $this->actingAs($taiKhoan)->get(route('account.switch'));

        $response->assertOk()
            ->assertViewIs('auth.switch-account')
            ->assertSee('Quay lại, giữ nguyên đăng nhập');

        $this->assertAuthenticatedAs($taiKhoan);
    }
}
