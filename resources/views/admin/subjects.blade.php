
@extends('layouts.admin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin/subject.css') }}">
@endpush
@section('title', 'Quản lý Danh mục Môn học')

@section('content')
<div class="admin-subject-page">

    <div class="admin-subject-card">

        <div class="admin-subject-heading">
            <h2>Danh mục Môn học</h2>

            <button type="button" class="btn btn-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#modalThemMonHoc">
                <i class="bi bi-plus-lg"></i>
                Thêm môn học
            </button>
        </div>

        {{-- THÔNG BÁO --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- BẢNG DANH SÁCH --}}
        <div class="table-responsive">
            <table class="table subject-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 8%">ID</th>
                        <th style="width: 22%">Tên môn học</th>
                        <th>Mô tả</th>
                        <th class="text-end" style="width: 130px">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($danhSachMonHoc as $monHoc)
                        <tr>
                            <td>#{{ $monHoc->ma_mon_hoc }}</td>

                            <td>
                                <strong>{{ $monHoc->ten_mon_hoc }}</strong>
                            </td>

                            <td class="subject-description">
                                {{ $monHoc->mo_ta ?: 'Chưa có mô tả' }}
                            </td>

                            <td class="text-end">
                                <button type="button"
                                        class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSua{{ $monHoc->ma_mon_hoc }}">
                                    Sửa
                                </button>

                                <form action="{{ route('admin.subjects.destroy', $monHoc->ma_mon_hoc) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa môn học này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL SỬA --}}
                        <div class="modal fade"
                             id="modalSua{{ $monHoc->ma_mon_hoc }}"
                             tabindex="-1"
                             aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <form action="{{ route('admin.subjects.update', $monHoc->ma_mon_hoc) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Cập nhật môn học</h5>
                                            <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Tên môn học</label>
                                                <input type="text"
                                                       name="ten_mon_hoc"
                                                       class="form-control"
                                                       maxlength="100"
                                                       value="{{ $monHoc->ten_mon_hoc }}"
                                                       required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Mô tả</label>
                                                <textarea name="mo_ta"
                                                          class="form-control"
                                                          rows="4">{{ $monHoc->mo_ta }}</textarea>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">
                                                Hủy
                                            </button>

                                            <button type="submit" class="btn btn-primary">
                                                Lưu thay đổi
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                Chưa có môn học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- MODAL THÊM MÔN HỌC --}}
<div class="modal fade" id="modalThemMonHoc" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Thêm môn học</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên môn học</label>
                        <input type="text"
                               name="ten_mon_hoc"
                               class="form-control"
                               maxlength="100"
                               placeholder="Nhập tên môn học"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="mo_ta"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Nhập mô tả môn học"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Hủy
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Thêm môn học
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
