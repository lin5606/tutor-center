<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email')->unique();
            $table->string('mat_khau');
            $table->rememberToken();
            $table->string('so_dien_thoai')->unique();
            $table->string('anh_dai_dien')->nullable();
            $table->string('trang_thai')->nullable();
            $table->timestamp('ngay_tao')->nullable();
            $table->softDeletes();
        });

        Schema::create('vai_tro', function (Blueprint $table) {
            $table->id('ma_vai_tro');
            $table->string('ten_vai_tro');
        });

        Schema::create('tai_khoan_vai_tro', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan');
            $table->unsignedBigInteger('ma_vai_tro');
        });
    }

    public function test_user_can_update_account_details(): void
    {
        $taiKhoan = TaiKhoan::create([
            'ho_ten' => 'Nguyen Van A',
            'email' => 'a@example.test',
            'mat_khau' => Hash::make('Password123'),
            'so_dien_thoai' => '0901234567',
        ]);

        $response = $this->actingAs($taiKhoan)->put(route('account.update'), [
            'ho_ten' => 'Nguyen Van B',
            'email' => 'b@example.test',
            'so_dien_thoai' => '0907654321',
        ]);

        $response->assertRedirect(route('account.detail'));
        $this->assertDatabaseHas('tai_khoan', [
            'mataikhoan' => $taiKhoan->mataikhoan,
            'ho_ten' => 'Nguyen Van B',
            'email' => 'b@example.test',
        ]);
    }

    public function test_login_with_remember_me_stores_a_remember_token(): void
    {
        $taiKhoan = TaiKhoan::create([
            'ho_ten' => 'Nguyen Van A',
            'email' => 'a@example.test',
            'mat_khau' => Hash::make('Password123'),
            'so_dien_thoai' => '0901234567',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'a@example.test',
            'mat_khau' => 'Password123',
            'remember' => 'on',
        ]);

        $response->assertRedirect('/');
        $this->assertNotEmpty($taiKhoan->fresh()->getRememberToken());
    }

    public function test_user_can_change_password(): void
    {
        $taiKhoan = TaiKhoan::create([
            'ho_ten' => 'Nguyen Van A',
            'email' => 'a@example.test',
            'mat_khau' => Hash::make('Password123'),
            'so_dien_thoai' => '0901234567',
        ]);

        $response = $this->actingAs($taiKhoan)->put(route('account.password.update'), [
            'mat_khau_hien_tai' => 'Password123',
            'mat_khau_moi' => 'Password456',
            'mat_khau_moi_confirmation' => 'Password456',
        ]);

        $response->assertRedirect(route('account.password'));
        $taiKhoan->refresh();
        $this->assertTrue(Hash::check('Password456', $taiKhoan->mat_khau));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $taiKhoan = TaiKhoan::create([
            'ho_ten' => 'Nguyen Van A',
            'email' => 'a@example.test',
            'mat_khau' => Hash::make('Password123'),
            'so_dien_thoai' => '0901234567',
        ]);

        $response = $this->actingAs($taiKhoan)->put(route('account.password.update'), [
            'mat_khau_hien_tai' => 'SaiMatKhau',
            'mat_khau_moi' => 'Password456',
            'mat_khau_moi_confirmation' => 'Password456',
        ]);

        $response->assertSessionHasErrors('mat_khau_hien_tai');
    }
}
