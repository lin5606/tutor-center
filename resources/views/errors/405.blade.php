@extends('layouts.app')

@section('title', '405 Method Not Allowed')

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-danger">405</h1>
    <h2 class="mb-3">Phương thức không được phép</h2>
    <p class="text-muted">Yêu cầu của bạn không hợp lệ hoặc không được hỗ trợ.</p>
    <a href="{{ url('/') }}" class="btn btn-primary mt-3">Về trang chủ</a>
</div>
@endsection