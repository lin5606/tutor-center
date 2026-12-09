
@extends('layouts.admin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin/subject.css') }}">
@endpush
@section('title', 'Quản lý môn học')

@section('content')
<div class="admin-subject-page">

    <div class="admin-subject-card">

        <div class="admin-subject-heading">
            <h2>Danh sách môn học</h2>

            <button type="button" class="btn btn-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#modalThemMonHoc">
                <i class="bi bi-plus-lg"></i>
                Thêm môn học
            </button>
        </div>

        @include('components.alert')

        @php($showTrash = request('tab') === 'trash')
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $showTrash ? '' : 'active' }}" id="subjects-active-tab"
                        data-bs-toggle="tab" data-bs-target="#subjects-active" type="button" role="tab"
                        aria-selected="{{ $showTrash ? 'false' : 'true' }}">
                    Môn học
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $showTrash ? 'active' : '' }}" id="subjects-trash-tab"
                        data-bs-toggle="tab" data-bs-target="#subjects-trash" type="button" role="tab"
                        aria-selected="{{ $showTrash ? 'true' : 'false' }}">
                    Thùng rác <span class="badge text-bg-secondary">{{ $danhSachMonHocDaXoa->total() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade {{ $showTrash ? '' : 'show active' }}" id="subjects-active" role="tabpanel">
                {{-- BẢNG DANH SÁCH --}}
                <div class="table-responsive">
            <table class="table subject-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 8%">Mã môn học</th>
                        <th style="width: 22%">Tên môn học</th>
                        <th>Mô tả</th>
                        <th class="text-end" style="width: 130px">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($danhSachMonHoc as $monHoc)
                        <tr>
                            <td class="text-center subject-code-column">
                                {{ $monHoc->ma_mon_hoc }}
                            </td>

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
                                      onsubmit="return confirm('Chuyển môn học này vào thùng rác?')">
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
            {{ $danhSachMonHoc->links() }}
            </div>
        </div>

        <div class="tab-pane fade {{ $showTrash ? 'show active' : '' }}" id="subjects-trash" role="tabpanel">
            <div class="table-responsive">
                <table class="table subject-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 8%">Mã môn học</th>
                            <th style="width: 22%">Tên môn học</th>
                            <th>Mô tả</th>
                            <th>Ngày xóa</th>
                            <th class="text-end" style="width: 210px">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhSachMonHocDaXoa as $monHoc)
                            <tr>
                                <td class="text-center subject-code-column">{{ $monHoc->ma_mon_hoc }}</td>
                                <td><strong>{{ $monHoc->ten_mon_hoc }}</strong></td>
                                <td class="subject-description">{{ $monHoc->mo_ta ?: 'Chưa có mô tả' }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($monHoc->deleted_at)->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.subjects.restore', $monHoc->ma_mon_hoc) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">
                                            Khôi phục
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.subjects.force-delete', $monHoc->ma_mon_hoc) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Xóa vĩnh viễn môn học này? Thao tác này không thể hoàn tác.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            Xóa vĩnh viễn
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Thùng rác đang trống.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $danhSachMonHocDaXoa->links() }}
            </div>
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
