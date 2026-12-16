<?php

namespace Tests\Feature;

use App\Enums\TrangThaiDuyetHoSo;
use App\Enums\TrangThaiTaiKhoan;
use App\Models\HoSoGiaSu;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TutorProfileReviewTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoan $tutor;

    private HoSoGiaSu $hoSo;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email');
            $table->string('mat_khau');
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
            $table->softDeletes();
        });
        Schema::create('ho_so_gia_su', function (Blueprint $table) {
            $table->id('ma_ho_so');
            $table->unsignedBigInteger('mataikhoan');
            $table->string('truong_hoc')->nullable();
            $table->string('chuyen_nganh')->nullable();
            $table->integer('nam_tot_nghiep')->nullable();
            $table->string('anh_minh_chung')->nullable();
            $table->text('gioi_thieu')->nullable();
            $table->string('hinh_thuc_day');
            $table->string('trang_thai_duyet');
            $table->text('ly_do_tu_choi')->nullable();
        });
        Schema::create('gia_su_mon_hoc', function (Blueprint $table) {
            $table->unsignedBigInteger('ma_ho_so');
            $table->unsignedBigInteger('ma_mon_hoc');
        });

        DB::table('mon_hoc')->insert([['ten_mon_hoc' => 'Toán'], ['ten_mon_hoc' => 'Lý'], ['ten_mon_hoc' => 'Hóa']]);
        $this->tutor = TaiKhoan::create([
            'ho_ten' => 'Gia sư test',
            'email' => 'tutor@example.test',
            'mat_khau' => 'password',
            'trang_thai' => TrangThaiTaiKhoan::HoatDong,
        ]);
        $role = VaiTro::create(['ten_vai_tro' => VaiTro::GIA_SU]);
        $this->tutor->vaiTros()->attach($role->ma_vai_tro);
        $this->hoSo = HoSoGiaSu::create([
            'mataikhoan' => $this->tutor->mataikhoan,
            'truong_hoc' => 'HVNH',
            'nam_tot_nghiep' => 2024,
            'gioi_thieu' => "Dòng 1\nDòng 2",
            'hinh_thuc_day' => 'truc_tiep',
            'trang_thai_duyet' => TrangThaiDuyetHoSo::DaDuyet,
        ]);
        $this->hoSo->monHocs()->attach([1, 2]);
    }

    public static function cases(): array
    {
        return [
            'không đổi gì' => [[], 'da_duyet'],
            'đổi hình thức dạy' => [['hinh_thuc_day' => 'ca_hai'], 'da_duyet'],
            'đổi trường' => [['truong_hoc' => 'Trường khác'], 'cho_duyet'],
            'đổi năm' => [['nam_tot_nghiep' => '2020'], 'cho_duyet'],
            'đổi giới thiệu' => [['gioi_thieu' => 'Nội dung mới'], 'cho_duyet'],
            'đổi môn' => [['mon_hocs' => ['1', '3']], 'cho_duyet'],
        ];
    }

    #[DataProvider('cases')]
    public function test_approved_profile_is_reviewed_again_only_when_needed(array $changes, string $expected): void
    {
        $this->save($changes);

        $this->assertSame($expected, $this->hoSo->fresh()->trang_thai_duyet->value);
    }

    public function test_new_evidence_image_requires_review(): void
    {
        $this->save(['anh_minh_chung' => UploadedFile::fake()->image('bang.png')]);

        $this->assertSame(TrangThaiDuyetHoSo::ChoDuyet, $this->hoSo->fresh()->trang_thai_duyet);
    }

    public function test_rejected_profile_returns_to_pending_even_when_unchanged(): void
    {
        $this->hoSo->update(['trang_thai_duyet' => TrangThaiDuyetHoSo::TuChoi, 'ly_do_tu_choi' => 'Ảnh mờ']);
        $this->save([]);

        $this->assertSame(TrangThaiDuyetHoSo::ChoDuyet, $this->hoSo->fresh()->trang_thai_duyet);
        $this->assertNull($this->hoSo->fresh()->ly_do_tu_choi);
    }

    private function save(array $changes): void
    {
        $this->actingAs($this->tutor)->put(route('tutor.profile.update'), array_merge([
            'truong_hoc' => 'HVNH',
            'chuyen_nganh' => '',
            'nam_tot_nghiep' => '2024',
            'gioi_thieu' => "Dòng 1\r\nDòng 2",
            'hinh_thuc_day' => 'truc_tiep',
            'mon_hocs' => ['2', '1'],
        ], $changes))->assertSessionHasNoErrors()->assertSessionHas('success');
    }
}
