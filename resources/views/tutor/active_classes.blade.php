@extends('layouts.app')

@section('title', 'Lớp đang dạy')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Lớp đang dạy của tôi</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @forelse($lopDangDay as $lop)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="fw-bold">{{ $lop->tieu_de }}</h5>
                    <span class="badge bg-success">{{ $lop->trang_thai->label() }}</span>
                </div>
                <p class="mb-1"><strong>Môn học:</strong> {{ $lop->monHoc->ten_mon_hoc }}</p>
                <p class="mb-1"><strong>Địa chỉ:</strong> {{ $lop->dia_chi_rieng_tu ?? 'Học trực tuyến' }}</p>
                <p class="mb-1"><strong>SĐT phụ huynh:</strong> {{ $lop->phuHuynh->so_dien_thoai }}</p>
                <p class="mb-1"><strong>Lịch dạy:</strong>
                    @foreach($lop->lichHocs as $lich)
                        <span class="badge bg-secondary">
                            {{ $lich->thu_trong_tuan->label() }} ({{ substr($lich->gio_bat_dau, 0, 5) }} - {{ substr($lich->gio_ket_thuc, 0, 5) }})
                        </span>
                    @endforeach
                </p>
            </div>
        </div>
    @empty
        <p class="text-muted">Bạn chưa có lớp nào đang dạy.</p>
    @endforelse
</div>
@endsection