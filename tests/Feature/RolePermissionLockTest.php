<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\QuyenHan;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RolePermissionLockTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoan $admin;

    private VaiTro $adminRole;

    private QuyenHan $permission;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email');
            $table->string('mat_khau');
            $table->string('so_dien_thoai')->nullable();
            $table->string('anh_dai_dien')->nullable();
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

        $this->admin = TaiKhoan::create([
            'ho_ten' => 'Admin',
            'email' => 'admin@example.test',
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
        $this->adminRole = VaiTro::create(['ten_vai_tro' => VaiTro::QUAN_TRI_VIEN]);
        $this->admin->vaiTros()->attach($this->adminRole->ma_vai_tro);

        $this->permission = QuyenHan::create([
            'ten_quyen' => 'lop_hoc.duyet',
            'nhom_chuc_nang' => 'lop_hoc',
        ]);
    }

    public function test_admin_role_permissions_cannot_be_changed(): void
    {
        $this->adminRole->quyenHans()->attach($this->permission->ma_quyen);

        $this->actingAs($this->admin)
            ->post(route('admin.roles.permissions', $this->adminRole->ma_vai_tro), ['quyen_hans' => []])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('vai_tro_quyen_han', [
            'ma_vai_tro' => $this->adminRole->ma_vai_tro,
            'ma_quyen' => $this->permission->ma_quyen,
        ]);
        $this->assertTrue($this->admin->fresh()->hasPermission('bat_ky.quyen_nao'));
    }

    public function test_end_user_roles_cannot_receive_any_permission(): void
    {
        foreach ([VaiTro::PHU_HUYNH, VaiTro::GIA_SU] as $tenVaiTro) {
            $role = VaiTro::create(['ten_vai_tro' => $tenVaiTro]);

            $this->actingAs($this->admin)
                ->post(route('admin.roles.permissions', $role->ma_vai_tro), [
                    'quyen_hans' => [$this->permission->ma_quyen],
                ])
                ->assertSessionHas('error');

            $this->assertDatabaseMissing('vai_tro_quyen_han', ['ma_vai_tro' => $role->ma_vai_tro]);
        }
    }

    public function test_staff_roles_can_still_be_configured(): void
    {
        $role = VaiTro::create(['ten_vai_tro' => 'Kiểm duyệt viên']);

        $this->actingAs($this->admin)
            ->post(route('admin.roles.permissions', $role->ma_vai_tro), [
                'quyen_hans' => [$this->permission->ma_quyen],
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('vai_tro_quyen_han', [
            'ma_vai_tro' => $role->ma_vai_tro,
            'ma_quyen' => $this->permission->ma_quyen,
        ]);
    }

    public function test_rbac_tab_only_renders_permission_forms_for_staff_roles(): void
    {
        $parentRole = VaiTro::create(['ten_vai_tro' => VaiTro::PHU_HUYNH]);
        $tutorRole = VaiTro::create(['ten_vai_tro' => VaiTro::GIA_SU]);
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Kế toán']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Toàn quyền hệ thống — không thể chỉnh sửa')
            ->assertSee('Vai trò người dùng cuối — quyền cố định')
            ->assertSee(route('admin.roles.permissions', $staffRole->ma_vai_tro), false)
            ->assertSee('id="r'.$staffRole->ma_vai_tro.'_p'.$this->permission->ma_quyen.'"', false);

        foreach ([$this->adminRole, $parentRole, $tutorRole] as $lockedRole) {
            $response
                ->assertDontSee(route('admin.roles.permissions', $lockedRole->ma_vai_tro), false)
                ->assertDontSee('id="r'.$lockedRole->ma_vai_tro.'_p', false);
        }
    }
}
