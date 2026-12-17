<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiTaiKhoan;
use App\Models\HoSoGiaSu;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký tài khoản (Phụ huynh hoặc Gia sư)
    public function register(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $validated = $request->validate([
            'ho_ten'        => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:100', 'unique:tai_khoan,email'],
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9,10}$/', 'unique:tai_khoan,so_dien_thoai'],
            'mat_khau'      => ['required', 'string', 'min:6', 'confirmed'],
            'vai_tro'       => ['required', 'in:phu_huynh,gia_su'],
        ], [
            'ho_ten.required'        => 'Vui lòng nhập họ và tên.',
            'email.required'         => 'Vui lòng nhập địa chỉ email.',
            'email.email'            => 'Địa chỉ email không đúng định dạng.',
            'email.unique'           => 'Email này đã được sử dụng.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex'    => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'so_dien_thoai.unique'   => 'Số điện thoại này đã được đăng ký.',
            'mat_khau.required'      => 'Vui lòng nhập mật khẩu.',
            'mat_khau.min'           => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'mat_khau.confirmed'     => 'Mật khẩu xác nhận không khớp.',
            'vai_tro.in'             => 'Vai trò đăng ký không hợp lệ.',
        ]);

        // 2. Xác định tên vai trò hợp lệ (chặn tự đăng ký vai trò Quản trị viên)
        $tenVaiTro = $validated['vai_tro'] === 'gia_su' ? 'Gia sư' : 'Phụ huynh';

        // 3. Ghi dữ liệu trong DB::transaction() vì ghi nhiều bảng
        DB::transaction(function () use ($validated, $tenVaiTro) {
            $taiKhoan = TaiKhoan::create([
                'ho_ten'        => $validated['ho_ten'],
                'email'         => $validated['email'],
                'so_dien_thoai' => $validated['so_dien_thoai'],
                'mat_khau'      => Hash::make($validated['mat_khau']),
                'trang_thai'    => TrangThaiTaiKhoan::HoatDong,
            ]);

            $vaiTro = VaiTro::firstOrCreate(['ten_vai_tro' => $tenVaiTro]);
            $taiKhoan->vaiTros()->attach($vaiTro->ma_vai_tro);

            // Nếu đăng ký làm Gia sư, khởi tạo sẵn bản ghi hồ sơ trống ở trạng thái chờ duyệt
            if ($validated['vai_tro'] === 'gia_su') {
                HoSoGiaSu::firstOrCreate(['mataikhoan' => $taiKhoan->mataikhoan]);
            }
        });

        // 4. Chuyển hướng sang trang đăng nhập kèm thông báo
        return redirect()
            ->route('login')
            ->with('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập để tiếp tục.');
    }

    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    public function sendPasswordResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                Rule::exists('tai_khoan', 'email')->whereNull('deleted_at'),
            ],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.exists' => 'Email này chưa được đăng ký tài khoản trong hệ thống.',
        ]);

        $status = Password::sendResetLink(['email' => $validated['email']]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Hướng dẫn đặt lại mật khẩu đã được gửi đến hộp thư của bạn.',
            );
        }

        if ($status === Password::INVALID_USER) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email này chưa được đăng ký tài khoản trong hệ thống.']);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->with('error', 'Bạn vừa yêu cầu đặt lại mật khẩu. Vui lòng chờ một phút rồi thử lại.');
        }

        return back()->withErrors([
            'email' => 'Không thể gửi hướng dẫn đặt lại mật khẩu. Vui lòng thử lại sau.',
        ]);
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset_password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'mat_khau' => ['required', 'string', 'min:6', 'confirmed'],
            'mat_khau_confirmation' => ['required', 'string'],
        ], [
            'token.required' => 'Liên kết đặt lại mật khẩu không hợp lệ.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'mat_khau.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'mat_khau_confirmation.required' => 'Vui lòng xác nhận mật khẩu mới.',
        ]);

        $status = Password::reset([
            'email' => $validated['email'],
            'token' => $validated['token'],
            'password' => $validated['mat_khau'],
            'password_confirmation' => $validated['mat_khau_confirmation'],
        ], function (TaiKhoan $taiKhoan, string $password) {
            $taiKhoan->forceFill([
                'mat_khau' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Đặt lại mật khẩu thành công. Bạn có thể đăng nhập bằng mật khẩu mới.');
        }

        $message = match ($status) {
            Password::INVALID_USER => 'Không tìm thấy tài khoản với email này.',
            Password::INVALID_TOKEN => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.',
            Password::RESET_THROTTLED => 'Bạn vừa yêu cầu đặt lại mật khẩu. Vui lòng chờ một phút rồi thử lại.',
            default => 'Không thể đặt lại mật khẩu. Vui lòng yêu cầu liên kết mới.',
        };

        return back()->withErrors(['email' => $message]);
    }

    // Giao diện Chuyển đổi tài khoản: hiển thị trang xác nhận
    public function showSwitchAccountForm()
    {
        return view('auth.switch-account');
    }

    // Giao diện Chi tiết tài khoản: lấy người đang đăng nhập kèm vai trò
    public function showAccount(Request $request)
    {
        $taiKhoan = $request->user()->load('vaiTros');

        return view('auth.account-detail', compact('taiKhoan'));
    }

    // Lưu thay đổi ở giao diện Chi tiết tài khoản
    public function updateAccount(Request $request)
    {
        $taiKhoan = $request->user();

        $validated = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                // Email không được trùng người khác, bỏ qua chính tài khoản đang sửa
                Rule::unique('tai_khoan', 'email')->ignore($taiKhoan->mataikhoan, 'mataikhoan'),
            ],
            'so_dien_thoai' => [
                'required',
                'regex:/^0[0-9]{9,10}$/',
                Rule::unique('tai_khoan', 'so_dien_thoai')->ignore($taiKhoan->mataikhoan, 'mataikhoan'),
            ],
            'anh_dai_dien' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'so_dien_thoai.unique' => 'Số điện thoại này đã được sử dụng.',
            'anh_dai_dien.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'anh_dai_dien.max' => 'Ảnh đại diện không được vượt quá 2MB.',
        ]);

        // Nếu có chọn ảnh mới: xóa ảnh cũ rồi lưu ảnh mới vào thư mục avatars
        if ($request->hasFile('anh_dai_dien')) {
            if ($taiKhoan->anh_dai_dien) {
                Storage::disk('public')->delete($taiKhoan->anh_dai_dien);
            }

            $validated['anh_dai_dien'] = $request->file('anh_dai_dien')->store('avatars', 'public');
        }

        $taiKhoan->update([
            'ho_ten' => $validated['ho_ten'],
            'email' => $validated['email'],
            'so_dien_thoai' => $validated['so_dien_thoai'],
            'anh_dai_dien' => $validated['anh_dai_dien'] ?? $taiKhoan->anh_dai_dien,
        ]);

        return redirect()->route('account.detail')->with('success', 'Cập nhật thông tin tài khoản thành công.');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $taiKhoan = $request->user();

        $validated = $request->validate([
            'mat_khau_hien_tai' => ['required', 'string'],
            'mat_khau_moi' => ['required', 'string', 'min:6', 'confirmed', 'different:mat_khau_hien_tai'],
        ], [
            'mat_khau_hien_tai.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'mat_khau_moi.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau_moi.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'mat_khau_moi.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'mat_khau_moi.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
        ]);

        if (!Hash::check($validated['mat_khau_hien_tai'], $taiKhoan->mat_khau)) {
            return back()->withErrors([
                'mat_khau_hien_tai' => 'Mật khẩu hiện tại không chính xác.',
            ]);
        }

        $taiKhoan->update([
            'mat_khau' => Hash::make($validated['mat_khau_moi']),
        ]);

        $request->session()->regenerate();

        return redirect()->route('account.password')->with('success', 'Đổi mật khẩu thành công.');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'mat_khau' => ['required', 'string'],
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Email không đúng định dạng.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        // 2. Truy vấn tài khoản và kiểm tra mật khẩu bằng Hash::check()
        $taiKhoan = TaiKhoan::with('vaiTros')
            ->where('email', $validated['email'])
            ->first();

        if (!$taiKhoan || !Hash::check($validated['mat_khau'], $taiKhoan->mat_khau)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        // 3. Kiểm tra trạng thái hoạt động
        if ($taiKhoan->trang_thai !== TrangThaiTaiKhoan::HoatDong) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ trung tâm để được hỗ trợ.']);
        }

        // 4. Đăng nhập & tái tạo session chống Session Fixation
        Auth::login($taiKhoan, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($taiKhoan->canAccessAdminPanel()) {
            return redirect()->route('admin.home')
                ->with('success', 'Đăng nhập trang quản lý thành công!');
        }

        return redirect()->intended(url('/'))
            ->with('success', 'Chào mừng ' . $taiKhoan->ho_ten . ' quay trở lại!');
    }

    // Hàm logout
    // Dùng chung cho nút Đăng xuất và giao diện Chuyển đổi tài khoản
    public function logout(Request $request)
    {
        Auth::logout();

        // Hủy phiên đăng nhập cũ và tạo lại mã CSRF mới
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Bấm từ trang Chuyển đổi tài khoản thì về trang đăng nhập, còn lại về trang chủ
        if ($request->boolean('switch')) {
            return redirect()->route('login');
        }

        return redirect()->route('home');
    }
}