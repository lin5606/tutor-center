@extends('layouts.admin')

@section('title', 'Quản lý môn học')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Quản lý môn học</h2>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            Thêm môn học
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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

    @php($showTrash = request('tab') === 'trash')
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <button class="nav-link {{ $showTrash ? '' : 'active' }}" data-bs-toggle="tab"
                    data-bs-target="#subjects-active" type="button" role="tab">
                Môn học
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $showTrash ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#subjects-trash" type="button" role="tab">
                Thùng rác <span class="badge text-bg-secondary">{{ $danhSachMonHocDaXoa->total() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <section class="tab-pane fade {{ $showTrash ? '' : 'show active' }}" id="subjects-active" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên môn học</th>
                            <th>Mô tả</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhSachMonHoc as $monHoc)
                            <tr>
                                <td>{{ $monHoc->ma_mon_hoc }}</td>
                                <td>{{ $monHoc->ten_mon_hoc }}</td>
                                <td>{{ $monHoc->mo_ta ?: 'Chưa có mô tả' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary" type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editSubject{{ $monHoc->ma_mon_hoc }}">
                                        Sửa
                                    </button>
                                    <form action="{{ route('admin.subjects.destroy', $monHoc->ma_mon_hoc) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Chuyển môn học vào thùng rác?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Chưa có môn học nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $danhSachMonHoc->links() }}
            </div>
        </section>

        <section class="tab-pane fade {{ $showTrash ? 'show active' : '' }}" id="subjects-trash" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên môn học</th>
                            <th>Mô tả</th>
                            <th>Ngày xóa</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhSachMonHocDaXoa as $monHoc)
                            <tr>
                                <td>{{ $monHoc->ma_mon_hoc }}</td>
                                <td>{{ $monHoc->ten_mon_hoc }}</td>
                                <td>{{ $monHoc->mo_ta ?: 'Chưa có mô tả' }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($monHoc->deleted_at)->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.subjects.restore', $monHoc->ma_mon_hoc) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success" type="submit">Khôi phục</button>
                                    </form>
                                    <form action="{{ route('admin.subjects.force-delete', $monHoc->ma_mon_hoc) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Xóa vĩnh viễn? Thao tác này không thể hoàn tác.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Xóa vĩnh viễn</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Thùng rác đang trống.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $danhSachMonHocDaXoa->links() }}
            </div>
        </section>
    </div>
</div>

@foreach ($danhSachMonHoc as $monHoc)
    <div class="modal fade" id="editSubject{{ $monHoc->ma_mon_hoc }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.subjects.update', $monHoc->ma_mon_hoc) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Cập nhật môn học</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label" for="subjectName{{ $monHoc->ma_mon_hoc }}">Tên môn học</label>
                        <input class="form-control mb-3" id="subjectName{{ $monHoc->ma_mon_hoc }}"
                               name="ten_mon_hoc" value="{{ $monHoc->ten_mon_hoc }}" maxlength="100" required>
                        <label class="form-label" for="subjectDescription{{ $monHoc->ma_mon_hoc }}">Mô tả</label>
                        <textarea class="form-control" id="subjectDescription{{ $monHoc->ma_mon_hoc }}"
                                  name="mo_ta" rows="3">{{ $monHoc->mo_ta }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button class="btn btn-primary" type="submit">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Thêm môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="newSubjectName">Tên môn học</label>
                    <input class="form-control mb-3" id="newSubjectName" name="ten_mon_hoc" maxlength="100" required>
                    <label class="form-label" for="newSubjectDescription">Mô tả</label>
                    <textarea class="form-control" id="newSubjectDescription" name="mo_ta" rows="3"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button class="btn btn-primary" type="submit">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
