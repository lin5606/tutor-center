
@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('css/pages/tutor-approval.css') }}">

<div class="container-fluid py-4 tutor-approval-page">

    {{-- TIÊU ĐỀ --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Kiểm duyệt hồ sơ Gia sư</h3>
        <p class="text-muted mb-0">
            Kiểm tra thông tin và giấy tờ minh chứng của gia sư đăng ký
        </p>
    </div>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- DANH SÁCH HỒ SƠ --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                Kiểm duyệt hồ sơ năng lực Gia sư
            </h5>

            {{-- TÌM KIẾM VÀ LỌC --}}
            <form action="{{ route('admin.tutors.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="tu_khoa"
                           class="form-control"
                           placeholder="Tìm theo tên hoặc email gia sư..."
                           value="{{ request('tu_khoa') }}">
                </div>

                <div class="col-md-3">
                    <select name="trang_thai" class="form-select">
                        <option value="">Tất cả trạng thái</option>

                        <option value="cho_duyet"
                            {{ request('trang_thai') == 'cho_duyet' ? 'selected' : '' }}>
                            Chờ duyệt
                        </option>

                        <option value="da_duyet"
                            {{ request('trang_thai') == 'da_duyet' ? 'selected' : '' }}>
                            Đã duyệt
                        </option>

                        <option value="tu_choi"
                            {{ request('trang_thai') == 'tu_choi' ? 'selected' : '' }}>
                            Từ chối
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.tutors.index') }}"
                       class="btn btn-outline-secondary w-100">
                        Làm mới
                    </a>
                </div>

            </form>

            {{-- BẢNG HỒ SƠ --}}
            <div class="table-responsive">

                <table class="table align-middle table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>Gia sư</th>
                            <th>Trường ĐH / Chuyên ngành</th>
                            <th>Môn đăng ký</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($hoSoGiaSus as $hoSo)

                            <tr>

                                {{-- THÔNG TIN GIA SƯ --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $hoSo->taiKhoan->ho_ten ?? 'Chưa cập nhật' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $hoSo->taiKhoan->email ?? '' }}
                                    </small>
                                </td>

                                {{-- TRƯỜNG HỌC --}}
                                <td>
                                    <div>
                                        {{ $hoSo->truong_hoc ?? 'Chưa cập nhật' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $hoSo->chuyen_nganh ?? 'Chưa cập nhật chuyên ngành' }}
                                    </small>
                                </td>

                                {{-- MÔN ĐĂNG KÝ --}}
                                <td>
                                    @forelse($hoSo->monHocs as $monHoc)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $monHoc->ten_mon_hoc }}
                                        </span>
                                    @empty
                                        <span class="text-muted">
                                            Chưa đăng ký môn học
                                        </span>
                                    @endforelse
                                </td>

                                {{-- TRẠNG THÁI --}}
                                <td>
                                    @if($hoSo->trang_thai_duyet->value == 'da_duyet')
                                        <span class="badge bg-success">
                                            Đã duyệt
                                        </span>

                                    @elseif($hoSo->trang_thai_duyet->value == 'cho_duyet')
                                        <span class="badge bg-warning text-dark">
                                            Chờ duyệt
                                        </span>

                                    @else
                                        <span class="badge bg-danger">
                                            Từ chối
                                        </span>
                                    @endif
                                </td>

                                {{-- THAO TÁC --}}
                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#tutorModal{{ $hoSo->ma_ho_so }}">

                                        <i class="bi bi-eye"></i>
                                        Soi giấy tờ & Duyệt

                                    </button>

                                </td>

                            </tr>

                            {{-- MODAL CHI TIẾT --}}
                            @include('admin.partials.tutor_review_modal', [
                                'hoSo' => $hoSo
                            ])

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-folder2-open fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Không tìm thấy hồ sơ gia sư nào.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PHÂN TRANG --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $hoSoGiaSus->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
