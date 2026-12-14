<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\QuyenHan;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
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

    public function test_admin_account_roles_cannot_be_removed_or_extended(): void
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

        // Không được gán thêm vai trò cho tài khoản Quản trị viên
        $this->post(route('admin.users.roles', $admin->mataikhoan), [
            'vai_tros' => [$adminRoleId, $otherRole->ma_vai_tro],
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('tai_khoan_vai_tro', [
            'mataikhoan' => $admin->mataikhoan,
            'ma_vai_tro' => $adminRoleId,
        ]);
        $this->assertDatabaseMissing('tai_khoan_vai_tro', [
            'mataikhoan' => $admin->mataikhoan,
            'ma_vai_tro' => $otherRole->ma_vai_tro,
        ]);
    }

    public function test_admin_can_create_staff_with_a_limited_permission_role(): void
    {
        $admin = $this->makeAdmin();
        $this->assertTrue($admin->hasPermission('hoan_phi.xu_ly'));
        $permission = QuyenHan::create([
            'ten_quyen' => 'thanh_toan.xac_nhan',
            'nhom_chuc_nang' => 'thanh_toan',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.store_manager'), [
                'ho_ten' => 'Nhân viên kế toán',
                'email' => 'accounting@example.test',
                'so_dien_thoai' => '0901234567',
                'password' => 'SecurePassword123',
                'password_confirmation' => 'SecurePassword123',
                'quyen_hans' => [$permission->ma_quyen],
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $staff = TaiKhoan::where('email', 'accounting@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('SecurePassword123', $staff->mat_khau));
        $this->assertTrue($staff->hasPermission('thanh_toan.xac_nhan'));
        $this->assertFalse($staff->hasPermission('hoan_phi.xu_ly'));
        $this->assertTrue($staff->canAccessAdminPanel());
        $this->assertFalse($staff->hasRole('Quản trị viên'));
        $staffRole = $staff->vaiTros()->firstOrFail();
        $this->assertSame('Nhân viên #'.$staff->mataikhoan, $staffRole->ten_vai_tro);
        $this->assertTrue($staffRole->quyenHans->contains('ma_quyen', $permission->ma_quyen));
    }

    public function test_staff_can_open_only_their_admin_entry_point_and_cannot_manage_users(): void
    {
        $staff = $this->makeAccount('reviewer@example.test');
        $role = VaiTro::create(['ten_vai_tro' => 'Kiểm duyệt viên']);
        $permission = QuyenHan::create([
            'ten_quyen' => 'gia_su.duyet',
            'nhom_chuc_nang' => 'gia_su',
        ]);
        $role->quyenHans()->attach($permission->ma_quyen);
        $staff->vaiTros()->attach($role->ma_vai_tro);

        $this->actingAs($staff)
            ->get(route('admin.home'))
            ->assertRedirect(route('admin.tutors.index'));

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->post(route('admin.users.store_manager'), [])->assertForbidden();
    }

    public function test_staff_access_is_limited_to_assigned_permissions(): void
    {
        Route::get('/test-admin-permission', fn () => 'allowed')
            ->middleware(['auth', 'admin.access', 'permission.any:lop_hoc.duyet,lop_hoc.ghep_lop']);

        $staff = $this->makeAccount('class-staff@example.test');
        $role = VaiTro::create(['ten_vai_tro' => 'Điều phối lớp']);
        $permission = QuyenHan::create([
            'ten_quyen' => 'lop_hoc.ghep_lop',
            'nhom_chuc_nang' => 'lop_hoc',
        ]);
        $role->quyenHans()->attach($permission->ma_quyen);
        $staff->vaiTros()->attach($role->ma_vai_tro);

        $this->actingAs($staff)->get('/test-admin-permission')->assertOk()->assertSeeText('allowed');

        $unassigned = $this->makeAccount('unassigned@example.test');
        $this->actingAs($unassigned)->get('/test-admin-permission')->assertForbidden();
    }

    public function test_staff_cannot_be_assigned_the_full_admin_role(): void
    {
        $admin = $this->makeAdmin();
        $staff = $this->makeAccount('staff@example.test');
        $adminRoleId = VaiTro::where('ten_vai_tro', 'Quản trị viên')->value('ma_vai_tro');

        $this->actingAs($admin)
            ->post(route('admin.users.roles', $staff->mataikhoan), [
                'vai_tros' => [$adminRoleId],
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('tai_khoan_vai_tro', [
            'mataikhoan' => $staff->mataikhoan,
            'ma_vai_tro' => $adminRoleId,
        ]);

        $restrictedPermission = QuyenHan::create([
            'ten_quyen' => 'vai_tro.phan_quyen',
            'nhom_chuc_nang' => 'vai_tro',
        ]);
        $this->post(route('admin.users.store_manager'), [
            'ho_ten' => 'Super Admin mới',
            'email' => 'new-admin@example.test',
            'so_dien_thoai' => '0909876543',
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
            'quyen_hans' => [$restrictedPermission->ma_quyen],
        ])->assertSessionHasErrors('quyen_hans');

        $this->assertDatabaseMissing('tai_khoan', ['email' => 'new-admin@example.test']);
    }

    public function test_root_only_permissions_cannot_be_granted_to_staff_roles(): void
    {
        $admin = $this->makeAdmin();
        $staffRole = VaiTro::create(['ten_vai_tro' => 'Quản lý nhân sự']);
        $permission = QuyenHan::create([
            'ten_quyen' => 'nguoi_dung.quan_ly',
            'nhom_chuc_nang' => 'nguoi_dung',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.roles.permissions', $staffRole->ma_vai_tro), [
                'quyen_hans' => [$permission->ma_quyen],
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('vai_tro_quyen_han', [
            'ma_vai_tro' => $staffRole->ma_vai_tro,
            'ma_quyen' => $permission->ma_quyen,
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
