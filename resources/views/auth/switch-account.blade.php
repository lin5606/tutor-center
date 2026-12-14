@extends('layouts.auth')

@section('title', 'Chuyển đổi tài khoản')

@section('content')
    <h3 class="fw-bold mb-2" style="color: #0f172a;">Chuyển đổi tài khoản</h3>
    <p class="text-muted mb-4">
        Bạn sẽ được đăng xuất để đăng nhập bằng tài khoản khác. Nếu chưa muốn đổi, hãy quay lại trang trước.
    </p>

    <x-alert />

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <input type="hidden" name="switch" value="1">
        <button type="submit" class="btn btn-brand w-100 py-2">
            Đăng xuất và tiếp tục
        </button>
    </form>

    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary w-100 mt-2">
        Quay lại, giữ nguyên đăng nhập
    </a>
@endsection
