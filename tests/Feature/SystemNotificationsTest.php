<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\TutorApprovalController;
use App\Models\TaiKhoan;
use App\Notifications\SystemNotification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SystemNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_shows_unread_notifications_and_marks_them_read(): void
    {
        $this->createAccountSchema();
        Schema::create('vai_tro', function (Blueprint $table) {
            $table->id('ma_vai_tro');
            $table->string('ten_vai_tro');
        });
        Schema::create('tai_khoan_vai_tro', function (Blueprint $table) {
            $table->unsignedBigInteger('mataikhoan');
            $table->unsignedBigInteger('ma_vai_tro');
        });

        $user = TaiKhoan::create([
            'ho_ten' => 'Tutor Test',
            'email' => 'tutor@example.test',
            'mat_khau' => 'password',
        ]);
        $user->notify(new SystemNotification(
            'Thông báo cần đọc',
            route('tutor.payments.index', [], false),
        ));
        $this->actingAs($user);

        $this->view('partials.header')
            ->assertSee('Thông báo cần đọc')
            ->assertSee('Chưa đọc')
            ->assertSee('bg-danger');

        $notification = $user->notifications()->firstOrFail();
        $this->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('tutor.payments.index', [], false));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_tutor_profile_approval_creates_a_database_notification(): void
    {
        $this->createAccountSchema();
        Schema::create('nhat_ky_hoat_dong', function (Blueprint $table) {
            $table->id('ma_nhat_ky');
            $table->unsignedBigInteger('mataikhoan')->nullable();
            $table->string('hanh_dong');
            $table->string('doi_tuong');
            $table->text('mo_ta')->nullable();
            $table->timestamp('ngay_tao')->nullable()->useCurrent();
        });
        Schema::create('ho_so_gia_su', function (Blueprint $table) {
            $table->id('ma_ho_so');
            $table->unsignedBigInteger('mataikhoan');
            $table->string('trang_thai_duyet');
            $table->text('ly_do_tu_choi')->nullable();
        });

        $user = TaiKhoan::create([
            'ho_ten' => 'Tutor Test',
            'email' => 'tutor@example.test',
            'mat_khau' => 'password',
        ]);
        $hoSoId = DB::table('ho_so_gia_su')->insertGetId([
            'mataikhoan' => $user->mataikhoan,
            'trang_thai_duyet' => 'cho_duyet',
        ], 'ma_ho_so');

        (new TutorApprovalController())->approve($hoSoId);

        $this->assertSame(
            'Hồ sơ gia sư của bạn đã được duyệt.',
            $user->notifications()->firstOrFail()->data['message'],
        );
    }

    private function createAccountSchema(): void
    {
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id('mataikhoan');
            $table->string('ho_ten');
            $table->string('email')->nullable();
            $table->string('mat_khau');
        });
    }
}
