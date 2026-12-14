<?php

namespace Tests\Feature;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\LopHoc;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

// Kiểm thử luồng giao diện: Đăng ký, Đăng nhập, Chính sách, 404, Đăng yêu cầu nhiều khung lịch, Khóa/mở khóa tài khoản
class UiFlowsTest extends TestCase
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

        Schema::create('ho_so_gia_su', function (Blueprint $table) {
            $table->id('ma_ho_so');
            $table->unsignedBigInteger('mataikhoan');
            $table->string('hinh_thuc_day')->nullable();
            $table->string('trang_thai_duyet')->default('cho_duyet');
        });

        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id('ma_mon_hoc');
            $table->string('ten_mon_hoc');
            $table->text('mo_ta')->nullable();
            $table->softDeletes();
        });

        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->unsignedBigInteger('ma_mon_hoc')->nullable();
            $table->unsignedBigInteger('ma_gia_su_duoc_giao')->nullable();
            $table->string('tieu_de')->nullable();
            $table->string('khoi_lop')->nullable();
            $table->string('hinh_thuc_day')->nullable();
            $table->string('quan_huyen')->nullable();
            $table->string('dia_chi_rieng_tu')->nullable();
            $table->decimal('muc_gia', 12, 2)->nullable();
            $table->string('don_vi_gia')->nullable();
            $table->text('yeu_cau_them')->nullable();
            $table->string('trang_thai')->nullable();
            $table->softDeletes();
        });

        Schema::create('lich_hoc', function (Blueprint $table) {
            $table->id('ma_lich_hoc');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->string('thu_trong_tuan');
            $table->string('gio_bat_dau');
            $table->string('gio_ket_thuc');
        });

        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id('ma_thanh_toan');
            $table->unsignedBigInteger('ma_gia_su');
        });

        Schema::create('nhat_ky_hoat_dong', function (Blueprint $table) {
            $table->id('ma_nhat_ky');
            $table->unsignedBigInteger('mataikhoan')->nullable();
            $table->string('hanh_dong', 100);
            $table->string('doi_tuong', 100);
            $table->text('mo_ta')->nullable();
            $table->timestamp('ngay_tao')->nullable()->useCurrent();
        });
    }

    // ---------- Đăng ký ----------

    public function test_register_page_renders_role_choices_and_password_toggles(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="vai_tro"', false)
            ->assertSee('data-target="mat_khau_confirmation"', false);
    }

    public function test_parent_and_tutor_can_register(): void
    {
        $this->post(route('register.post'), $this->registerPayload('ph@example.test', '0901111111', 'phu_huynh'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->post(route('register.post'), $this->registerPayload('gs@example.test', '0902222222', 'gia_su'))
            ->assertRedirect(route('login'));

        $phuHuynh = TaiKhoan::where('email', 'ph@example.test')->firstOrFail();
        $giaSu = TaiKhoan::where('email', 'gs@example.test')->firstOrFail();

        $this->assertTrue($phuHuynh->hasRole(VaiTro::PHU_HUYNH));
        $this->assertTrue($giaSu->hasRole(VaiTro::GIA_SU));
        $this->assertTrue(Hash::check('Secret123', $phuHuynh->mat_khau));
        $this->assertDatabaseHas('ho_so_gia_su', ['mataikhoan' => $giaSu->mataikhoan]);
        $this->assertDatabaseMissing('ho_so_gia_su', ['mataikhoan' => $phuHuynh->mataikhoan]);
    }

    public function test_register_rejects_duplicates_mismatched_password_and_admin_role(): void
    {
        $this->makeAccount('dup@example.test', phone: '0903333333');

        $this->post(route('register.post'), array_merge(
            $this->registerPayload('dup@example.test', '0903333333', 'phu_huynh'),
            ['mat_khau_confirmation' => 'Khac123'],
        ))->assertSessionHasErrors(['email', 'so_dien_thoai', 'mat_khau']);

        $this->post(route('register.post'), $this->registerPayload('hacker@example.test', '0904444444', 'quan_tri_vien'))
            ->assertSessionHasErrors('vai_tro');

        $this->assertDatabaseMissing('tai_khoan', ['email' => 'hacker@example.test']);
    }

    // ---------- Đăng nhập ----------

    public function test_login_page_has_remember_me_forgot_link_and_password_toggle(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="remember"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee('data-target="mat_khau"', false);
    }

    public function test_login_success_wrong_password_and_locked_account(): void
    {
        $this->makeAccount('user@example.test', role: VaiTro::PHU_HUYNH);
        $this->makeAccount('locked@example.test', status: TrangThaiTaiKhoan::BiKhoa);

        $this->post(route('login.post'), ['email' => 'user@example.test', 'mat_khau' => 'sai-mat-khau'])
            ->assertSessionHasErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
        $this->assertGuest();

        $this->post(route('login.post'), ['email' => 'locked@example.test', 'mat_khau' => 'Secret123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.post'), ['email' => 'user@example.test', 'mat_khau' => 'Secret123'])
            ->assertRedirect(url('/'));
        $this->assertAuthenticated();
    }

    public function test_admin_login_goes_to_admin_panel(): void
    {
        $this->makeAccount('admin@example.test', role: VaiTro::QUAN_TRI_VIEN);

        $this->post(route('login.post'), ['email' => 'admin@example.test', 'mat_khau' => 'Secret123'])
            ->assertRedirect(route('admin.home'));
    }

    // ---------- Trang tĩnh ----------

    public function test_policy_page_renders_without_cccd(): void
    {
        $this->get(route('policy'))
            ->assertOk()
            ->assertSee('Cam kết Bảo mật')
            ->assertSee('thẻ sinh viên')
            ->assertDontSee('CCCD')
            ->assertDontSee('căn cước');
    }

    public function test_unknown_url_shows_custom_404_page(): void
    {
        $this->get('/trang-khong-ton-tai-xyz')
            ->assertNotFound()
            ->assertSee('Không tìm thấy trang');
    }

    // ---------- Phụ huynh: nhiều khung lịch ----------

    public function test_parent_can_post_a_class_with_multiple_schedule_slots(): void
    {
        $parent = $this->makeAccount('ph@example.test', role: VaiTro::PHU_HUYNH);

        $this->actingAs($parent)
            ->post(route('parent.classes.store'), $this->classPayload([
                ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '18:00', 'gio_ket_thuc' => '19:30'],
                ['thu_trong_tuan' => 'thu_4', 'gio_bat_dau' => '18:00', 'gio_ket_thuc' => '19:30'],
                ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '19:30', 'gio_ket_thuc' => '21:00'],
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('parent.classes.create'));

        $lop = LopHoc::firstOrFail();
        $this->assertSame(3, DB::table('lich_hoc')->where('ma_lop_hoc', $lop->ma_lop_hoc)->count());
    }

    public function test_overlapping_or_invalid_schedule_slots_are_rejected(): void
    {
        $parent = $this->makeAccount('ph@example.test', role: VaiTro::PHU_HUYNH);
        $this->actingAs($parent);

        $this->post(route('parent.classes.store'), $this->classPayload([
            ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '18:00', 'gio_ket_thuc' => '19:30'],
            ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '19:00', 'gio_ket_thuc' => '20:00'],
        ]))->assertSessionHasErrors('lich_hoc');

        $this->post(route('parent.classes.store'), $this->classPayload([
            ['thu_trong_tuan' => 'thu_3', 'gio_bat_dau' => '20:00', 'gio_ket_thuc' => '19:00'],
        ]))->assertSessionHasErrors('lich_hoc.0.gio_ket_thuc');

        $this->post(route('parent.classes.store'), $this->classPayload([]))
            ->assertSessionHasErrors('lich_hoc');

        $this->assertDatabaseCount('lop_hoc', 0);
        $this->assertDatabaseCount('lich_hoc', 0);
    }

    public function test_non_parent_cannot_open_class_create_form(): void
    {
        $tutor = $this->makeAccount('gs@example.test', role: VaiTro::GIA_SU);

        $this->actingAs($tutor)->get(route('parent.classes.create'))->assertForbidden();
    }

    // ---------- Admin: khóa / mở khóa ----------

    public function test_admin_can_lock_and_unlock_an_account_and_locked_user_is_logged_out(): void
    {
        $admin = $this->makeAccount('admin@example.test', role: VaiTro::QUAN_TRI_VIEN);
        $user = $this->makeAccount('ph@example.test', role: VaiTro::PHU_HUYNH);

        $this->actingAs($admin)
            ->post(route('admin.users.toggle_status', $user->mataikhoan))
            ->assertSessionHas('success');
        $this->assertSame(TrangThaiTaiKhoan::BiKhoa, $user->fresh()->trang_thai);

        $this->actingAs($user->fresh())
            ->get(route('parent.classes.create'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($admin)
            ->post(route('admin.users.toggle_status', $user->mataikhoan))
            ->assertSessionHas('success');
        $this->assertSame(TrangThaiTaiKhoan::HoatDong, $user->fresh()->trang_thai);
    }

    public function test_admin_cannot_lock_themselves_or_another_admin(): void
    {
        $admin = $this->makeAccount('admin@example.test', role: VaiTro::QUAN_TRI_VIEN);
        $otherAdmin = $this->makeAccount('admin2@example.test');
        $otherAdmin->vaiTros()->attach(VaiTro::where('ten_vai_tro', VaiTro::QUAN_TRI_VIEN)->value('ma_vai_tro'));

        $this->actingAs($admin);
        $this->post(route('admin.users.toggle_status', $admin->mataikhoan))->assertSessionHas('error');
        $this->post(route('admin.users.toggle_status', $otherAdmin->mataikhoan))->assertSessionHas('error');

        $this->assertSame(TrangThaiTaiKhoan::HoatDong, $admin->fresh()->trang_thai);
        $this->assertSame(TrangThaiTaiKhoan::HoatDong, $otherAdmin->fresh()->trang_thai);
    }

    public function test_admin_users_page_filters_by_keyword_and_shows_all_tabs(): void
    {
        $admin = $this->makeAccount('admin@example.test', role: VaiTro::QUAN_TRI_VIEN);
        $this->makeAccount('nguyen-van-a@example.test');
        $this->makeAccount('tran-thi-b@example.test');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['keyword' => 'nguyen-van-a']))
            ->assertOk()
            ->assertSee('nguyen-van-a@example.test')
            ->assertDontSee('tran-thi-b@example.test')
            ->assertSee('Thùng rác')
            ->assertDontSee('Vai trò &amp; Ma trận phân quyền (RBAC)', false)
            ->assertDontSee('Cấu hình Quyền hạn theo Vai trò');
    }

    // ---------- Helpers ----------

    private function makeAccount(
        string $email,
        ?string $role = null,
        TrangThaiTaiKhoan $status = TrangThaiTaiKhoan::HoatDong,
        ?string $phone = null,
    ): TaiKhoan {
        $taiKhoan = TaiKhoan::create([
            'ho_ten' => 'Tài khoản '.$email,
            'email' => $email,
            'so_dien_thoai' => $phone,
            'mat_khau' => Hash::make('Secret123'),
            'trang_thai' => $status,
        ]);

        if ($role) {
            $taiKhoan->vaiTros()->attach(VaiTro::firstOrCreate(['ten_vai_tro' => $role])->ma_vai_tro);
        }

        return $taiKhoan;
    }

    private function registerPayload(string $email, string $phone, string $role): array
    {
        return [
            'ho_ten' => 'Người dùng mới',
            'email' => $email,
            'so_dien_thoai' => $phone,
            'mat_khau' => 'Secret123',
            'mat_khau_confirmation' => 'Secret123',
            'vai_tro' => $role,
        ];
    }

    private function classPayload(array $schedules): array
    {
        $maMonHoc = DB::table('mon_hoc')->value('ma_mon_hoc')
            ?? DB::table('mon_hoc')->insertGetId(['ten_mon_hoc' => 'Toán']);

        return [
            'tieu_de' => 'Tìm gia sư Toán',
            'ma_mon_hoc' => $maMonHoc,
            'khoi_lop' => 'Lớp 9',
            'hinh_thuc_day' => 'truc_tuyen',
            'muc_gia' => 200000,
            'don_vi_gia' => 'theo_buoi',
            'lich_hoc' => $schedules,
        ];
    }
}
