<?php

namespace Tests\Feature;

use App\Enums\HinhThucDay;
use App\Enums\TrangThaiTaiKhoan;
use App\Models\LopHoc;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ParentClassTeachingModeTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoan $parent;

    private int $maMonHoc;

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

        Schema::create('tai_khoan_vai_tro', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan');
            $table->unsignedBigInteger('ma_vai_tro');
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
            $table->unsignedBigInteger('ma_mon_hoc');
            $table->unsignedBigInteger('ma_gia_su_duoc_giao')->nullable();
            $table->string('tieu_de');
            $table->string('khoi_lop');
            $table->string('hinh_thuc_day');
            $table->string('quan_huyen')->nullable();
            $table->string('dia_chi_rieng_tu')->nullable();
            $table->decimal('muc_gia', 12, 2);
            $table->string('don_vi_gia');
            $table->text('yeu_cau_them')->nullable();
            $table->string('trang_thai');
            $table->text('ly_do_tu_choi')->nullable();
            $table->timestamp('ngay_tao')->nullable();
            $table->softDeletes();
        });

        Schema::create('lich_hoc', function (Blueprint $table) {
            $table->id('ma_lich_hoc');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->string('thu_trong_tuan');
            $table->string('gio_bat_dau');
            $table->string('gio_ket_thuc');
        });

        $this->parent = TaiKhoan::create([
            'ho_ten' => 'Phụ huynh test',
            'email' => 'parent@example.test',
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
        $role = VaiTro::create(['ten_vai_tro' => VaiTro::PHU_HUYNH]);
        $this->parent->vaiTros()->attach($role->ma_vai_tro);

        $this->maMonHoc = DB::table('mon_hoc')->insertGetId(['ten_mon_hoc' => 'Toán']);
    }

    public function test_create_form_lists_all_three_teaching_modes(): void
    {
        $this->actingAs($this->parent)
            ->get(route('parent.classes.create'))
            ->assertOk()
            ->assertSee('value="truc_tiep"', false)
            ->assertSee('value="truc_tuyen"', false)
            ->assertSee('value="ca_hai"', false)
            ->assertSee('Cả hai (Trực tiếp &amp; Trực tuyến)', false);
    }

    public function test_parent_can_post_a_class_with_both_teaching_modes(): void
    {
        $this->actingAs($this->parent)
            ->post(route('parent.classes.store'), $this->payload([
                'hinh_thuc_day' => HinhThucDay::CaHai->value,
                'quan_huyen' => 'Cầu Giấy',
                'dia_chi_rieng_tu' => '12 Trần Thái Tông',
            ]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $lop = LopHoc::firstOrFail();
        $this->assertSame(HinhThucDay::CaHai, $lop->hinh_thuc_day);
        $this->assertSame('Cầu Giấy', $lop->quan_huyen);
        $this->assertSame('12 Trần Thái Tông', $lop->dia_chi_rieng_tu);
    }

    public function test_address_is_required_for_both_teaching_modes(): void
    {
        $this->actingAs($this->parent)
            ->post(route('parent.classes.store'), $this->payload([
                'hinh_thuc_day' => HinhThucDay::CaHai->value,
            ]))
            ->assertSessionHasErrors(['quan_huyen', 'dia_chi_rieng_tu']);

        $this->assertDatabaseCount('lop_hoc', 0);
    }

    public function test_address_is_optional_and_cleared_for_online_classes(): void
    {
        $this->actingAs($this->parent)
            ->post(route('parent.classes.store'), $this->payload([
                'hinh_thuc_day' => HinhThucDay::TrucTuyen->value,
                'quan_huyen' => 'Không dùng',
            ]))
            ->assertSessionHasNoErrors();

        $lop = LopHoc::firstOrFail();
        $this->assertNull($lop->quan_huyen);
        $this->assertNull($lop->dia_chi_rieng_tu);
    }

    public function test_unknown_teaching_mode_is_rejected(): void
    {
        $this->actingAs($this->parent)
            ->post(route('parent.classes.store'), $this->payload([
                'hinh_thuc_day' => 'khong_hop_le',
                'quan_huyen' => 'Cầu Giấy',
                'dia_chi_rieng_tu' => '12 Trần Thái Tông',
            ]))
            ->assertSessionHasErrors('hinh_thuc_day');
    }

    public function test_tutor_can_open_class_info_only_after_fee_is_confirmed(): void
    {
        Schema::create('don_ung_tuyen', function (Blueprint $table) {
            $table->id('ma_don_ung_tuyen');
            $table->unsignedBigInteger('ma_lop_hoc');
            $table->unsignedBigInteger('ma_gia_su');
            $table->text('loi_nhan')->nullable();
            $table->string('trang_thai');
            $table->timestamp('ngay_tao')->nullable();
        });

        $this->parent->update(['so_dien_thoai' => '0912345678']);
        $tutor = TaiKhoan::create([
            'ho_ten' => 'Gia sư test',
            'email' => 'tutor@example.test',
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
        $role = VaiTro::create(['ten_vai_tro' => VaiTro::GIA_SU]);
        $tutor->vaiTros()->attach($role->ma_vai_tro);

        $lop = LopHoc::create([
            'ma_phu_huynh' => $this->parent->mataikhoan,
            'ma_mon_hoc' => $this->maMonHoc,
            'ma_gia_su_duoc_giao' => $tutor->mataikhoan,
            'tieu_de' => 'Lớp Toán 9',
            'khoi_lop' => 'Lớp 9',
            'hinh_thuc_day' => HinhThucDay::CaHai,
            'quan_huyen' => 'Cầu Giấy',
            'dia_chi_rieng_tu' => '12 Trần Thái Tông',
            'muc_gia' => 200000,
            'don_vi_gia' => 'theo_buoi',
            'trang_thai' => 'cho_dong_phi',
        ]);

        DB::table('don_ung_tuyen')->insert([
            'ma_lop_hoc' => $lop->ma_lop_hoc,
            'ma_gia_su' => $tutor->mataikhoan,
            'trang_thai' => 'duoc_chon',
        ]);
        $url = route('tutor.classes.show', $lop->ma_lop_hoc);

        foreach (['cho_dong_phi' => false, 'da_huy' => false, 'dang_day' => true, 'hoan_thanh' => true] as $status => $visible) {
            $lop->update(['trang_thai' => $status]);
            $response = $this->actingAs($tutor)->get($url);
            $list = $this->actingAs($tutor)->get(route('tutor.applications.index'))
                ->assertOk()
                ->assertSee('Lớp Toán 9');

            if ($visible) {
                $response->assertOk()->assertSee('0912345678')->assertSee('12 Trần Thái Tông');
                $list->assertSee($url);
            } else {
                $response->assertForbidden()->assertDontSee('0912345678')->assertDontSee('12 Trần Thái Tông');
                $list->assertDontSee($url);
            }
        }
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'tieu_de' => 'Tìm gia sư Toán lớp 9',
            'ma_mon_hoc' => $this->maMonHoc,
            'khoi_lop' => 'Lớp 9',
            'muc_gia' => 200000,
            'don_vi_gia' => 'theo_buoi',
            'lich_hoc' => [
                ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '18:00', 'gio_ket_thuc' => '19:30'],
            ],
        ], $overrides);
    }
}
