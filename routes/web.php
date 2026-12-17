<?php

use Illuminate\Support\Facades\Route;

// Controllers Công khai & Xác thực
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassPublicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;

// Controllers Phụ huynh
use App\Http\Controllers\ParentClassController;
use App\Http\Controllers\ReviewController;

// Controllers Gia sư
use App\Http\Controllers\TutorApplicationController;
use App\Http\Controllers\TutorPaymentController;
use App\Http\Controllers\TutorProfileController;

// Controllers Quản trị viên (Admin)
use App\Http\Controllers\Admin\ClassManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentRefundController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TutorApprovalController;
use App\Http\Controllers\Admin\UserRoleController;

/*
|--------------------------------------------------------------------------
| 1. PHÂN HỆ CÔNG KHAI (Khách, Phụ huynh, Gia sư đều xem được)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lien-he', [HomeController::class, 'contact'])->name('contact');
Route::post('/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead'])
    ->middleware('auth')
    ->name('notifications.read');

// Các trang giới thiệu & chính sách
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');
// Giao diện Lịch sử hình thành (trang tĩnh)
Route::get('/lich-su-hinh-thanh', [PageController::class, 'history'])->name('history');
Route::get('/gia-tri-cot-loi', [PageController::class, 'coreValues'])->name('core_values');
Route::get('/chinh-sach', [PageController::class, 'policy'])->name('policy');

// Danh sách & chi tiết lớp học công khai (ẩn địa chỉ riêng tư)
// Giao diện Lớp học: danh sách và bộ lọc
Route::get('/lop-hoc', [ClassPublicController::class, 'index'])->name('classes.index');
// Giao diện Chi tiết lớp học: id trên đường dẫn phải là số
Route::get('/lop-hoc/{id}', [ClassPublicController::class, 'show'])
    ->whereNumber('id')
    ->name('classes.show');

// Danh sách & chi tiết gia sư đã duyệt
Route::get('/gia-su', [HomeController::class, 'tutors'])->name('tutors.index');
Route::get('/gia-su/{id}', [HomeController::class, 'tutorDetail'])
    ->whereNumber('id')
    ->name('tutors.show');

/*
|--------------------------------------------------------------------------
| 2. PHÂN HỆ XÁC THỰC (Đăng nhập, Đăng ký, Đăng xuất)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');

    Route::get('/dang-ky', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.post');

    Route::get('/quen-mat-khau', [AuthController::class, 'showForgotPasswordForm'])
        ->name('password.request');
    Route::post('/quen-mat-khau', [AuthController::class, 'sendPasswordResetLink'])
        ->name('password.email');
    Route::get('/dat-lai-mat-khau/{token}', [AuthController::class, 'showResetPasswordForm'])
        ->name('password.reset');
    Route::post('/dat-lai-mat-khau', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// Giao diện Chuyển đổi tài khoản (phải đăng nhập)
Route::get('/doi-tai-khoan', [AuthController::class, 'showSwitchAccountForm'])
    ->middleware('auth')
    ->name('account.switch');

Route::middleware('auth')->group(function () {
    // Giao diện Chi tiết tài khoản: GET để xem, PUT để lưu thay đổi
    Route::get('/tai-khoan/chi-tiet', [AuthController::class, 'showAccount'])
        ->name('account.detail');
    Route::put('/tai-khoan/chi-tiet', [AuthController::class, 'updateAccount'])
        ->name('account.update');
    Route::get('/tai-khoan/doi-mat-khau', [AuthController::class, 'showChangePassword'])
        ->name('account.password');
    Route::put('/tai-khoan/doi-mat-khau', [AuthController::class, 'changePassword'])
        ->name('account.password.update');
});

// Đăng xuất, dùng chung cho nút Đăng xuất và trang Chuyển đổi tài khoản
Route::post('/dang-xuat', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| 3. PHÂN HỆ PHỤ HUYNH (Yêu cầu đăng nhập & vai trò Phụ huynh)
|--------------------------------------------------------------------------
*/
Route::prefix('phu-huynh')
    ->name('parent.')
    ->middleware(['auth', 'role:Phụ huynh'])
    ->group(function () {
        // Quản lý lớp học của tôi (đặt route tĩnh /tao-moi trước {id})
        Route::get('/lop-hoc', [ParentClassController::class, 'index'])->name('classes.index');
        Route::get('/lop-hoc/trang-thai/{trangThai}', [ParentClassController::class, 'index'])
            ->name('classes.filter');
        Route::get('/lop-hoc/tao-moi', [ParentClassController::class, 'create'])->name('classes.create');
        Route::post('/lop-hoc', [ParentClassController::class, 'store'])->name('classes.store');

        Route::get('/lop-hoc/{id}/sua', [ParentClassController::class, 'edit'])
            ->whereNumber('id')
            ->name('classes.edit');
        Route::put('/lop-hoc/{id}', [ParentClassController::class, 'update'])
            ->whereNumber('id')
            ->name('classes.update');
        Route::post('/lop-hoc/{id}/huy', [ParentClassController::class, 'cancel'])
            ->whereNumber('id')
            ->name('classes.cancel');
            Route::delete('/lop-hoc/{id}', [ParentClassController::class, 'destroy'])
    ->whereNumber('id')
    ->name('classes.destroy');
    Route::get('/lop-hoc/thung-rac', [ParentClassController::class, 'trash'])
    ->name('classes.trash');

Route::patch('/lop-hoc/{id}/khoi-phuc', [ParentClassController::class, 'restore'])
    ->whereNumber('id')
    ->name('classes.restore');

        // Đánh giá chất lượng gia sư
        // GET: mở form đánh giá, POST: lưu đánh giá
        Route::get('/lop-hoc/{maLopHoc}/danh-gia', [ReviewController::class, 'create'])
            ->whereNumber('maLopHoc')
            ->name('reviews.create');
        Route::post('/lop-hoc/{maLopHoc}/danh-gia', [ReviewController::class, 'store'])
            ->whereNumber('maLopHoc')
            ->name('reviews.store');
    });

/*
|--------------------------------------------------------------------------
| 4. PHÂN HỆ GIA SƯ (Yêu cầu đăng nhập & vai trò Gia sư)
|--------------------------------------------------------------------------
*/
Route::prefix('gia-su')
    ->name('tutor.')
    ->middleware(['auth', 'role:Gia sư'])
    ->group(function () {
        // Hồ sơ năng lực gia sư
        Route::get('/ho-so', [TutorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/ho-so', [TutorProfileController::class, 'update'])->name('profile.update');

        // Ứng tuyển & lớp dạy
        Route::get('/ung-tuyen', [TutorApplicationController::class, 'index'])->name('applications.index');
        Route::get('/lop-hoc/{id}', [TutorApplicationController::class, 'showClass'])
            ->whereNumber('id')
            ->name('classes.show');
        Route::post('/lop-hoc/{id}/ung-tuyen', [TutorApplicationController::class, 'store'])
            ->whereNumber('id')
            ->middleware('tutor.approved')
            ->name('applications.store');
        Route::post('/ung-tuyen/{id}/rut', [TutorApplicationController::class, 'withdraw'])
            ->whereNumber('id')
            ->name('applications.withdraw');

        Route::get('/lop-dang-day', [TutorApplicationController::class, 'activeClasses'])->name('active_classes');

        // Thanh toán phí nhận lớp & xem lịch sử hoàn phí
        // Mở trang Thanh toán & Hoàn phí
        Route::get('/thanh-toan', [TutorPaymentController::class, 'index'])->name('payments.index');
        // Gia sư gửi mã giao dịch và ảnh biên lai (id là mã lớp học)
        Route::post('/thanh-toan/{id}/nop-minh-chung', [TutorPaymentController::class, 'submitProof'])
            ->whereNumber('id')
            ->name('payments.submit');
        // Gia sư gửi yêu cầu hoàn phí (id là mã thanh toán)
        Route::post('/thanh-toan/{id}/yeu-cau-hoan-phi', [TutorPaymentController::class, 'requestRefund'])
            ->whereNumber('id')
            ->name('payments.refunds.store');
    });

/*
|--------------------------------------------------------------------------
| 5. PHÂN HỆ QUẢN TRỊ VIÊN - ADMIN (RBAC theo role & permission)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.access'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'home'])->name('home');

        // Dashboard tổng quan
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:tong_quan.xem')
            ->name('dashboard');

        // Người dùng & Phân quyền RBAC
        Route::middleware(['role:Quản trị viên', 'permission:nguoi_dung.quan_ly'])->group(function () {
            Route::get('/nguoi-dung', [UserRoleController::class, 'index'])->name('users.index');
            // Tạo tài khoản nhân viên quản lý
            Route::post('/nguoi-dung/nhan-vien-quan-ly', [UserRoleController::class, 'storeManagerAccount'])
                ->name('users.store_manager');
            Route::delete('/nguoi-dung/{taiKhoan}', [UserRoleController::class, 'destroy'])
                ->whereNumber('taiKhoan')
                ->name('users.destroy');
            Route::post('/nguoi-dung/{id}/restore', [UserRoleController::class, 'restore'])
                ->whereNumber('id')
                ->name('users.restore');
            Route::delete('/nguoi-dung/{id}/force-delete', [UserRoleController::class, 'forceDelete'])
                ->whereNumber('id')
                ->name('users.force-delete');
            Route::match(['post', 'patch'], '/nguoi-dung/{taiKhoan}/trang-thai', [UserRoleController::class, 'toggleStatus'])
                ->whereNumber('taiKhoan')
                ->name('users.toggle_status');
            Route::match(['post', 'put'], '/nguoi-dung/{taiKhoan}/vai-tro', [UserRoleController::class, 'updateUserRoles'])
                ->whereNumber('taiKhoan')
                ->name('users.roles');
            Route::match(['post', 'put'], '/nguoi-dung/{taiKhoan}/quyen-han', [UserRoleController::class, 'updateUserPermissions'])
                ->whereNumber('taiKhoan')
                ->name('users.permissions');
        });

        Route::middleware(['role:Quản trị viên', 'permission:vai_tro.phan_quyen'])->group(function () {
            Route::post('/vai-tro', [UserRoleController::class, 'storeRole'])->name('roles.store');
            Route::match(['post', 'put'], '/vai-tro/{vaiTro}/quyen-han', [UserRoleController::class, 'updateRolePermissions'])
                ->whereNumber('vaiTro')
                ->name('roles.permissions');
        });

        // Duyệt hồ sơ gia sư
        Route::middleware('permission:gia_su.duyet')->group(function () {
            Route::get('/gia-su', [TutorApprovalController::class, 'index'])->name('tutors.index');
            Route::post('/gia-su/{id}/duyet', [TutorApprovalController::class, 'approve'])
                ->whereNumber('id')
                ->name('tutors.approve');
            Route::post('/gia-su/{id}/tu-choi', [TutorApprovalController::class, 'reject'])
                ->whereNumber('id')
                ->name('tutors.reject');
        });

        // Quản lý môn học
        Route::middleware('permission:mon_hoc.quan_ly')->group(function () {
            Route::get('/mon-hoc', [SubjectController::class, 'index'])->name('subjects.index');
            Route::post('/mon-hoc', [SubjectController::class, 'store'])->name('subjects.store');
            Route::put('/mon-hoc/{id}', [SubjectController::class, 'update'])
                ->whereNumber('id')
                ->name('subjects.update');
            Route::delete('/mon-hoc/{id}', [SubjectController::class, 'destroy'])
                ->whereNumber('id')
                ->name('subjects.destroy');
            Route::post('/mon-hoc/{id}/restore', [SubjectController::class, 'restore'])
                ->whereNumber('id')
                ->name('subjects.restore');
            Route::delete('/mon-hoc/{id}/force', [SubjectController::class, 'forceDelete'])
                ->whereNumber('id')
                ->name('subjects.force-delete');
        });

        // Duyệt tin & Ghép lớp
        Route::middleware('permission:lop_hoc.duyet')->group(function () {
            Route::get('/lop-hoc/xuat-csv', [ClassManagementController::class, 'exportCsv'])
                ->name('classes.export');
            Route::post('/lop-hoc/{id}/duyet', [ClassManagementController::class, 'approve'])
                ->whereNumber('id')
                ->name('classes.approve');
            Route::post('/lop-hoc/{id}/tu-choi', [ClassManagementController::class, 'reject'])
                ->whereNumber('id')
                ->name('classes.reject');
            Route::get('/lop-hoc/{id}/in-phieu', [ClassManagementController::class, 'printAssignment'])
                ->whereNumber('id')
                ->name('classes.print');
        });

        Route::get('/lop-hoc', [ClassManagementController::class, 'index'])
            ->middleware('permission.any:lop_hoc.duyet,lop_hoc.ghep_lop')
            ->name('classes.index');

        // Ghép lớp
        Route::middleware('permission:lop_hoc.ghep_lop')->group(function () {
            Route::post('/lop-hoc/{id}/ghep-lop', [ClassManagementController::class, 'assign'])
                ->whereNumber('id')
                ->name('classes.assign');
            Route::post('/lop-hoc/{id}/hoan-thanh', [ClassManagementController::class, 'complete'])
                ->whereNumber('id')
                ->name('classes.complete');
        });

        // Thanh toán & Hoàn phí
        Route::get('/thanh-toan/xuat-csv', [PaymentRefundController::class, 'exportReport'])
            ->middleware('permission.any:thanh_toan.xac_nhan,hoan_phi.xu_ly')
            ->name('payments.export');
        Route::get('/thanh-toan', [PaymentRefundController::class, 'index'])
            ->middleware('permission.any:thanh_toan.xac_nhan,hoan_phi.xu_ly')
            ->name('payments.index');
        Route::middleware('permission:thanh_toan.xac_nhan')->group(function () {
            Route::get('/thanh-toan/{id}/in', [PaymentRefundController::class, 'printPaymentReceipt'])
                ->whereNumber('id')
                ->name('payments.print');
            Route::match(['post', 'patch'], '/thanh-toan/{id}/xac-nhan', [PaymentRefundController::class, 'confirmPayment'])
                ->whereNumber('id')
                ->name('payments.confirm');
            Route::match(['post', 'patch'], '/thanh-toan/{id}/tu-choi', [PaymentRefundController::class, 'rejectPayment'])
                ->whereNumber('id')
                ->name('payments.reject');
        });
        Route::middleware('permission:hoan_phi.xu_ly')->group(function () {
            Route::get('/hoan-phi/{id}/in', [PaymentRefundController::class, 'printRefundReceipt'])
                ->whereNumber('id')
                ->name('refunds.print');
            Route::post('/hoan-phi', [PaymentRefundController::class, 'storeRefund'])->name('refunds.store');
            Route::match(['post', 'patch'], '/hoan-phi/{id}/duyet', [PaymentRefundController::class, 'approveRefund'])
                ->whereNumber('id')
                ->name('refunds.approve');
            Route::match(['post', 'patch'], '/hoan-phi/{id}/tu-choi', [PaymentRefundController::class, 'rejectRefund'])
                ->whereNumber('id')
                ->name('refunds.reject');
        });
    });

    Route::post('/lien-he', [HomeController::class, 'sendContact'])
    ->name('contact.send');
