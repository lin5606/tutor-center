@extends('layouts.auth')

{{-- GIAO DIỆN CHUYỂN ĐỔI TÀI KHOẢN | Đường dẫn: /doi-tai-khoan | Controller: AuthController, hàm showSwitchAccountForm và logout --}}
@section('title', 'Chuyển đổi tài khoản')

@section('content')
    <h3 class="fw-bold mb-2" style="color: #0f172a;">Chuyển đổi tài khoản</h3>
    <p class="text-muted mb-4">
        Bạn sẽ được đăng xuất để đăng nhập bằng tài khoản khác. Nếu chưa muốn đổi, hãy quay lại trang trước.
    </p>

    <x-alert />

    {{-- Đăng xuất tài khoản hiện tại, switch = 1 để sau đó chuyển về trang đăng nhập --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <input type="hidden" name="switch" value="1">
        <button type="submit" class="btn btn-brand w-100 py-2">
            Đăng xuất và tiếp tục
        </button>
    </form>

    {{-- Không đổi nữa thì quay lại trang trước --}}
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary w-100 mt-2">
        Quay lại, giữ nguyên đăng nhập
    </a>
@endsection
