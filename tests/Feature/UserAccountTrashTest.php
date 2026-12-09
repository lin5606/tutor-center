<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\QuyenHan;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserAccountTrashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email');
            $table->string('mat_khau');
            $table->string('so_dien_thoai')->nullable();
            $table->string('trang_thai');
            $table->rememberToken();
            $table->softDeletes();
        });

        Schema::create('vai_tro', function (Blueprint $table) {
            $table->id('ma_vai_tro');
            $table->string('ten_vai_tro');
        });

        Schema::create('quyen_han', function (Blueprint $table) {
            $table->id('ma_quyen');
            $table->string('ten_quyen');
            $table->string('nhom_chuc_nang');
        });

        Schema::create('tai_khoan_vai_tro', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan');
            $table->unsignedBigInteger('ma_vai_tro');
        });

        Schema::create('vai_tro_quyen_han', function (Blueprint $table) {
            $table->unsignedBigInteger('ma_vai_tro');
            $table->unsignedBigInteger('ma_quyen');
        });

        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_phu_huynh');
        });

        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_gia_su');
        });
    }

    public function test_admin_can_trash_restore_and_permanently_delete_an_account(): void
    {
        $this->actingAs($this->makeAdmin());
        $taiKhoan = $this->makeAccount('account@example.test');

        $this->delete(route('admin.users.destroy', $taiKhoan->mataikhoan))
            ->assertRedirect(route('admin.users.index', ['tab' => 'trash']));

        $this->assertSoftDeleted('tai_khoan', ['mataikhoan' => $taiKhoan->mataikhoan]);

        $this->get(route('admin.users.index', ['tab' => 'trash']))
            ->assertOk()
            ->assertSee('Thùng rác')
            ->assertSee('account@example.test');

        $this->post(route('admin.users.restore', $taiKhoan->mataikhoan))
            ->assertRedirect(route('admin.users.index', ['tab' => 'trash']));

        $this->assertNotSoftDeleted('tai_khoan', ['mataikhoan' => $taiKhoan->mataikhoan]);

        $taiKhoan->delete();
        $this->delete(route('admin.users.force-delete', $taiKhoan->mataikhoan))
            ->assertRedirect(route('admin.users.index', ['tab' => 'trash']));

        $this->assertDatabaseMissing('tai_khoan', ['mataikhoan' => $taiKhoan->mataikhoan]);
    }

    public function test_permanent_delete_is_blocked_for_accounts_referenced_by_classes(): void
    {
        $this->actingAs($this->makeAdmin());
        $taiKhoan = $this->makeAccount('parent@example.test');
        $taiKhoan->delete();
        DB::table('lop_hoc')->insert(['ma_phu_huynh' => $taiKhoan->mataikhoan]);

        $this->delete(route('admin.users.force-delete', $taiKhoan->mataikhoan))
            ->assertRedirect(route('admin.users.index', ['tab' => 'trash']))
            ->assertSessionHas('error');

        $this->assertSoftDeleted('tai_khoan', ['mataikhoan' => $taiKhoan->mataikhoan]);
    }

    public function test_admin_cannot_remove_the_admin_role_from_their_own_account(): void
    {
        $admin = $this->makeAdmin();
        $otherRole = VaiTro::create(['ten_vai_tro' => 'Kiểm duyệt viên']);
        $adminRoleId = VaiTro::where('ten_vai_tro', 'Quản trị viên')->value('ma_vai_tro');
        $this->actingAs($admin);

        $this->post(route('admin.users.roles', $admin->mataikhoan), [
            'vai_tros' => [$otherRole->ma_vai_tro],
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('tai_khoan_vai_tro', [
            'mataikhoan' => $admin->mataikhoan,
            'ma_vai_tro' => $adminRoleId,
        ]);

        $this->post(route('admin.users.roles', $admin->mataikhoan), [
            'vai_tros' => [$adminRoleId, $otherRole->ma_vai_tro],
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('tai_khoan_vai_tro', [
            'mataikhoan' => $admin->mataikhoan,
            'ma_vai_tro' => $adminRoleId,
        ]);
        $this->assertDatabaseHas('tai_khoan_vai_tro', [
            'mataikhoan' => $admin->mataikhoan,
            'ma_vai_tro' => $otherRole->ma_vai_tro,
        ]);
    }

    private function makeAdmin(): TaiKhoan
    {
        $admin = $this->makeAccount('admin@example.test');
        $role = VaiTro::create(['ten_vai_tro' => 'Quản trị viên']);
        $permission = QuyenHan::create([
            'ten_quyen' => 'nguoi_dung.quan_ly',
            'nhom_chuc_nang' => 'nguoi_dung',
        ]);
        $admin->vaiTros()->attach($role->ma_vai_tro);
        $role->quyenHans()->attach($permission->ma_quyen);

        return $admin;
    }

    private function makeAccount(string $email): TaiKhoan
    {
        return TaiKhoan::create([
            'ho_ten' => 'Test account',
            'email' => $email,
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
    }
}
