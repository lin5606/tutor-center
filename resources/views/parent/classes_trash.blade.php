@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-3">Thùng rác lớp học</h2>

    <a href="{{ route('parent.classes.index') }}"
       class="btn btn-outline-secondary mb-3">
        Về Lớp học của tôi
    </a>

    @forelse ($lopHocs as $lop)
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div>
                    <strong>{{ $lop->tieu_de }}</strong>
                    <div class="small text-muted">
                        Đã xóa lúc {{ $lop->deleted_at->format('H:i d/m/Y') }}
                    </div>
                </div>

                <form action="{{ route('parent.classes.restore', $lop->ma_lop_hoc) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        Khôi phục
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted">Thùng rác đang trống.</p>
    @endforelse

    {{ $lopHocs->links() }}
</div>
@endsection