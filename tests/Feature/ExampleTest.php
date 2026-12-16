<?php

namespace Tests\Feature;

use App\Enums\TrangThaiLopHoc;
use App\Models\LopHoc;
use App\Models\MonHoc;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('trang_thai');
            $table->softDeletes();
        });
        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id('ma_mon_hoc');
            $table->string('ten_mon_hoc');
            $table->softDeletes();
        });
        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_mon_hoc');
            $table->string('tieu_de');
            $table->string('khoi_lop');
            $table->string('hinh_thuc_day');
            $table->string('quan_huyen')->nullable();
            $table->decimal('muc_gia', 12, 2);
            $table->string('don_vi_gia');
            $table->string('trang_thai');
            $table->timestamp('ngay_tao')->nullable();
            $table->softDeletes();
        });
        Schema::create('ho_so_gia_su', function (Blueprint $table) {
            $table->id('ma_ho_so');
            $table->unsignedBigInteger('mataikhoan');
            $table->string('truong_hoc')->nullable();
            $table->string('chuyen_nganh')->nullable();
            $table->text('gioi_thieu')->nullable();
            $table->string('trang_thai_duyet');
        });
        Schema::create('danh_gia', function (Blueprint $table) {
            $table->id('ma_danh_gia');
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->unsignedBigInteger('ma_gia_su');
            $table->unsignedTinyInteger('so_sao');
            $table->text('nhan_xet')->nullable();
        });

        DB::table('tai_khoan')->insert([
            ['mataikhoan' => 1, 'ho_ten' => 'Approved Tutor', 'trang_thai' => 'hoat_dong'],
            ['mataikhoan' => 2, 'ho_ten' => 'Pending Tutor', 'trang_thai' => 'hoat_dong'],
        ]);
        DB::table('mon_hoc')->insert(['ma_mon_hoc' => 1, 'ten_mon_hoc' => 'Mathematics']);
        DB::table('lop_hoc')->insert([
            [
                'ma_lop_hoc' => 1,
                'ma_mon_hoc' => 1,
                'tieu_de' => 'Published class from database',
                'khoi_lop' => 'Grade 9',
                'hinh_thuc_day' => 'truc_tiep',
                'muc_gia' => 200000,
                'don_vi_gia' => 'theo_buoi',
                'trang_thai' => 'da_dang',
            ],
            [
                'ma_lop_hoc' => 2,
                'ma_mon_hoc' => 1,
                'tieu_de' => 'Unpublished class',
                'khoi_lop' => 'Grade 8',
                'hinh_thuc_day' => 'truc_tiep',
                'muc_gia' => 200000,
                'don_vi_gia' => 'theo_buoi',
                'trang_thai' => 'cho_duyet',
            ],
        ]);
        DB::table('ho_so_gia_su')->insert([
            ['ma_ho_so' => 1, 'mataikhoan' => 1, 'truong_hoc' => 'Approved University', 'trang_thai_duyet' => 'da_duyet'],
            ['ma_ho_so' => 2, 'mataikhoan' => 2, 'truong_hoc' => 'Pending University', 'trang_thai_duyet' => 'cho_duyet'],
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Published class from database')
            ->assertDontSee('Unpublished class')
            ->assertSee('Approved Tutor')
            ->assertDontSee('Pending Tutor')
            ->assertSee(route('classes.index'))
            ->assertSee(route('classes.show', 1));
    }

    /** TODO: Public class listings and details must never expose the private street address. */
    public function test_public_class_pages_do_not_expose_private_address(): void
    {
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email')->nullable();
            $table->string('mat_khau');
            $table->string('so_dien_thoai')->nullable();
            $table->string('anh_dai_dien')->nullable();
            $table->string('trang_thai')->nullable();
            $table->timestamp('ngay_tao')->nullable();
            $table->softDeletes();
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
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
        });

        $parent = TaiKhoan::create([
            'ho_ten' => 'Parent Test',
            'email' => 'parent@example.test',
            'mat_khau' => 'Password123!',
            'so_dien_thoai' => '0901111111',
        ]);
        $subject = MonHoc::create(['ten_mon_hoc' => 'Mathematics']);
        $class = LopHoc::create([
            'ma_phu_huynh' => $parent->mataikhoan,
            'ma_mon_hoc' => $subject->ma_mon_hoc,
            'tieu_de' => 'Math tutor required',
            'khoi_lop' => 'Grade 9',
            'hinh_thuc_day' => 'truc_tiep',
            'quan_huyen' => 'District 1',
            'dia_chi_rieng_tu' => '42 Private Street',
            'muc_gia' => 200000,
            'don_vi_gia' => 'theo_buoi',
            'trang_thai' => TrangThaiLopHoc::DaDang->value,
        ]);
        $closedClass = LopHoc::create([
            'ma_phu_huynh' => $parent->mataikhoan,
            'ma_mon_hoc' => $subject->ma_mon_hoc,
            'tieu_de' => 'Class no longer public',
            'khoi_lop' => 'Grade 8',
            'hinh_thuc_day' => 'truc_tiep',
            'quan_huyen' => 'District 1',
            'dia_chi_rieng_tu' => '42 Private Street',
            'muc_gia' => 200000,
            'don_vi_gia' => 'theo_buoi',
            'trang_thai' => TrangThaiLopHoc::DangDay->value,
        ]);

        $this->get(route('classes.show', $class))
            ->assertOk()
            ->assertDontSee('42 Private Street');
        $this->get(route('classes.show', $closedClass))
            ->assertNotFound();
        $this->get(route('classes.index'))
            ->assertOk()
            ->assertDontSee('42 Private Street');
    }
}
