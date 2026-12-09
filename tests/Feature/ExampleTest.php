<?php

namespace Tests\Feature;

use App\Enums\TrangThaiLopHoc;
use App\Models\LopHoc;
use App\Models\MonHoc;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $response = $this->get('/');

        $response->assertStatus(200);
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
        });
        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id('ma_mon_hoc');
            $table->string('ten_mon_hoc');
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

        $this->get(route('classes.show', $class))
            ->assertOk()
            ->assertDontSee('42 Private Street');
        $this->get(route('classes.index'))
            ->assertOk()
            ->assertDontSee('42 Private Street');
    }
}
