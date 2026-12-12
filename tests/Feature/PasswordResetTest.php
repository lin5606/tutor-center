<?php

namespace Tests\Feature;

use App\Models\TaiKhoan;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PasswordResetTest extends TestCase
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
            $table->softDeletes();
        });
    }

    public function test_user_can_request_a_password_reset_email(): void
    {
        $taiKhoan = $this->createAccount();
        Notification::fake();

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Quên mật khẩu?');

        $this->post(route('password.email'), ['email' => $taiKhoan->email])
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertSentTo($taiKhoan, ResetPassword::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $taiKhoan->email]);
    }

    public function test_unregistered_email_shows_a_red_validation_error(): void
    {
        Notification::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Email này chưa được đăng ký tài khoản trong hệ thống.'])
            ->assertSessionMissing('success');

        Notification::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'unknown@example.test']);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('is-invalid', false)
            ->assertSee('invalid-feedback', false)
            ->assertSee('Email này chưa được đăng ký tài khoản trong hệ thống.');
    }

    public function test_soft_deleted_email_is_treated_as_unregistered(): void
    {
        $taiKhoan = $this->createAccount();
        $taiKhoan->delete();
        Notification::fake();

        $this->post(route('password.email'), ['email' => $taiKhoan->email])
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('success');

        Notification::assertNothingSent();
    }

    public function test_auth_pages_have_password_visibility_toggles(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-target="mat_khau"', false)
            ->assertSee('bi bi-eye', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-target="mat_khau"', false)
            ->assertSee('data-target="mat_khau_confirmation"', false);
    }

    public function test_user_can_reset_password_with_a_valid_token(): void
    {
        $taiKhoan = $this->createAccount();
        $token = Password::broker()->createToken($taiKhoan);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $taiKhoan->email,
        ]))->assertOk()
            ->assertSee(route('password.update'))
            ->assertSee($taiKhoan->email);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $taiKhoan->email,
            'mat_khau' => 'NewPassword123',
            'mat_khau_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $taiKhoan->refresh();
        $this->assertTrue(Hash::check('NewPassword123', $taiKhoan->mat_khau));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $taiKhoan->email]);
    }

    public function test_invalid_reset_token_does_not_change_password(): void
    {
        $taiKhoan = $this->createAccount();

        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $taiKhoan->email,
            'mat_khau' => 'NewPassword123',
            'mat_khau_confirmation' => 'NewPassword123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldPassword123', $taiKhoan->fresh()->mat_khau));
    }

    private function createAccount(): TaiKhoan
    {
        return TaiKhoan::create([
            'ho_ten' => 'Test account',
            'email' => 'account@example.test',
            'mat_khau' => Hash::make('OldPassword123'),
        ]);
    }
}
