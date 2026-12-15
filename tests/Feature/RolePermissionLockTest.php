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

    public function test_rbac_management_tab_is_hidden_and_permissions_are_selected_when_creating_accounts(): void
    {
        $restrictedPermission = QuyenHan::create([
            'ten_quyen' => 'nguoi_dung.quan_ly',
            'nhom_chuc_nang' => 'nguoi_dung',
        ]);
        $rolePermission = QuyenHan::create([
            'ten_quyen' => 'vai_tro.phan_quyen',
            'nhom_chuc_nang' => 'vai_tro',
        ]);
        $additionalStaffPermission = QuyenHan::create([
            'ten_quyen' => 'lop_hoc.xem',
            'nhom_chuc_nang' => 'lop_hoc',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Quyền được giao')
            ->assertSee('name="quyen_hans[]"', false)
            ->assertSee('id="manager-permission-'.$this->permission->ma_quyen.'"', false)
            ->assertSee('id="manager-permission-'.$additionalStaffPermission->ma_quyen.'"', false)
            ->assertSee('Duyệt lớp')
            ->assertDontSee('lop_hoc.duyet')
            ->assertDontSee($restrictedPermission->ten_quyen)
            ->assertDontSee($rolePermission->ten_quyen)
            ->assertDontSee('id="manager-permission-'.$restrictedPermission->ma_quyen.'"', false)
            ->assertDontSee('id="manager-permission-'.$rolePermission->ma_quyen.'"', false)
            ->assertDontSee('Vai trò &amp; Ma trận phân quyền (RBAC)', false)
            ->assertDontSee('Cấu hình Quyền hạn theo Vai trò');
    }

    public function test_manager_account_can_receive_any_non_admin_permission_in_catalog(): void
    {
        $permission = QuyenHan::create([
            'ten_quyen' => 'lop_hoc.xem',
            'nhom_chuc_nang' => 'lop_hoc',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.users.store_manager'), [
                'ho_ten' => 'Nhân viên mới',
                'email' => 'staff@example.test',
                'so_dien_thoai' => '0901234567',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'quyen_hans' => [$permission->ma_quyen],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.users.index'));

        $account = TaiKhoan::where('email', 'staff@example.test')->firstOrFail();
        $role = $account->vaiTros()->firstOrFail();

        $this->assertDatabaseHas('vai_tro_quyen_han', [
            'ma_vai_tro' => $role->ma_vai_tro,
            'ma_quyen' => $permission->ma_quyen,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee('Nhân viên #'.$account->mataikhoan)
            ->assertSee(route('admin.users.permissions', $account->mataikhoan), false)
            ->assertSee('id="staff-permission-'.$permission->ma_quyen.'"', false)
            ->assertSee('data-permissions="'.$permission->ma_quyen.'"', false)
            ->assertSee('Duyệt lớp');

        $this->actingAs($this->admin)
            ->post(route('admin.users.permissions', $account->mataikhoan), [
                'quyen_hans' => [$this->permission->ma_quyen],
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('vai_tro_quyen_han', [
            'ma_vai_tro' => $role->ma_vai_tro,
            'ma_quyen' => $this->permission->ma_quyen,
        ]);
        $this->assertDatabaseMissing('vai_tro_quyen_han', [
            'ma_vai_tro' => $role->ma_vai_tro,
            'ma_quyen' => $permission->ma_quyen,
        ]);
    }

    public function test_user_list_shows_only_badges_for_admin_tutor_and_parent_accounts(): void
    {
        $parentRole = VaiTro::create(['ten_vai_tro' => VaiTro::PHU_HUYNH]);
        $tutorRole = VaiTro::create(['ten_vai_tro' => VaiTro::GIA_SU]);
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Duyệt hồ sơ gia sư']);
        $staffRole->quyenHans()->attach($this->permission->ma_quyen);

        $parent = $this->makeAccount('parent@example.test', $parentRole);
        $tutor = $this->makeAccount('tutor@example.test', $tutorRole);
        $staff = $this->makeAccount('staff@example.test', $staffRole);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Quản trị viên toàn quyền');

        // Admin, Gia sư, Phụ huynh: không có form gán vai trò, không có checkbox
        foreach ([$this->admin, $parent, $tutor] as $locked) {
            $response
                ->assertDontSee(route('admin.users.roles', $locked->mataikhoan), false)
                ->assertDontSee(route('admin.users.permissions', $locked->mataikhoan), false)
                ->assertDontSee('id="u'.$locked->mataikhoan.'_r', false);
        }

        // Nhân viên quản trị phụ: hiển thị quyền hiệu lực và nút mở hộp thoại phân quyền
        $response
            ->assertSee(route('admin.users.permissions', $staff->mataikhoan), false)
            ->assertSee('Duyệt lớp')
            ->assertDontSee('id="u'.$staff->mataikhoan.'_r'.$staffRole->ma_vai_tro.'"', false);

        foreach ([$this->adminRole, $parentRole, $tutorRole] as $hiddenRole) {
            $response->assertDontSee('id="u'.$staff->mataikhoan.'_r'.$hiddenRole->ma_vai_tro.'"', false);
        }
    }

    public function test_admin_account_roles_cannot_be_changed(): void
    {
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Duyệt hồ sơ gia sư']);

        $this->actingAs($this->admin)
            ->post(route('admin.users.roles', $this->admin->mataikhoan), [
                'vai_tros' => [$this->adminRole->ma_vai_tro, $staffRole->ma_vai_tro],
            ])
            ->assertSessionHas('error');

        $this->assertSame(
            [$this->adminRole->ma_vai_tro],
            $this->admin->vaiTros()->pluck('vai_tro.ma_vai_tro')->map(fn ($id) => (int) $id)->all(),
        );
    }

    public function test_tutor_and_parent_account_roles_cannot_be_changed(): void
    {
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Duyệt hồ sơ gia sư']);

        foreach ([VaiTro::PHU_HUYNH, VaiTro::GIA_SU] as $tenVaiTro) {
            $role = VaiTro::create(['ten_vai_tro' => $tenVaiTro]);
            $account = $this->makeAccount(md5($tenVaiTro).'@example.test', $role);

            $this->actingAs($this->admin)
                ->post(route('admin.users.roles', $account->mataikhoan), [
                    'vai_tros' => [$role->ma_vai_tro, $staffRole->ma_vai_tro],
                ])
                ->assertSessionHas('error');

            $this->assertDatabaseMissing('tai_khoan_vai_tro', [
                'mataikhoan' => $account->mataikhoan,
                'ma_vai_tro' => $staffRole->ma_vai_tro,
            ]);
            $this->assertDatabaseHas('tai_khoan_vai_tro', [
                'mataikhoan' => $account->mataikhoan,
                'ma_vai_tro' => $role->ma_vai_tro,
            ]);
        }
    }

    public function test_staff_cannot_be_assigned_tutor_or_parent_role(): void
    {
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Duyệt hồ sơ gia sư']);
        $otherStaffRole = VaiTro::create(['ten_vai_tro' => 'Quản lý môn học và lớp học']);
        $staff = $this->makeAccount('staff@example.test', $staffRole);

        foreach ([VaiTro::PHU_HUYNH, VaiTro::GIA_SU] as $tenVaiTro) {
            $role = VaiTro::create(['ten_vai_tro' => $tenVaiTro]);

            $this->actingAs($this->admin)
                ->post(route('admin.users.roles', $staff->mataikhoan), [
                    'vai_tros' => [$staffRole->ma_vai_tro, $role->ma_vai_tro],
                ])
                ->assertSessionHas('error');

            $this->assertDatabaseMissing('tai_khoan_vai_tro', [
                'mataikhoan' => $staff->mataikhoan,
                'ma_vai_tro' => $role->ma_vai_tro,
            ]);
        }

        // Gán vai trò quản trị phụ hợp lệ vẫn hoạt động
        $this->actingAs($this->admin)
            ->post(route('admin.users.roles', $staff->mataikhoan), [
                'vai_tros' => [$staffRole->ma_vai_tro, $otherStaffRole->ma_vai_tro],
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tai_khoan_vai_tro', [
            'mataikhoan' => $staff->mataikhoan,
            'ma_vai_tro' => $otherStaffRole->ma_vai_tro,
        ]);
    }

    private function makeAccount(string $email, VaiTro $role): TaiKhoan
    {
        $account = TaiKhoan::create([
            'ho_ten' => 'Tài khoản '.$email,
            'email' => $email,
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
        $account->vaiTros()->attach($role->ma_vai_tro);

        return $account;
    }
}
