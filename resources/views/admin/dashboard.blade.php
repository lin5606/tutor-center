@extends('layouts.admin')

{{-- GIAO DIỆN DASHBOARD TỔNG QUAN | Đường dẫn: /admin/dashboard | Controller: Admin/DashboardController, hàm index --}}
@section('page_title', 'Dashboard Tổng quan')
@section('page_icon', 'bi bi-speedometer2')

@php
    // Giá trị mặc định để trang không bị lỗi khi thiếu dữ liệu
    $tongNguoiDung = $tongNguoiDung ?? 0;
    $giaSuChoDuyet = $giaSuChoDuyet ?? 0;
    $lopDangMo = $lopDangMo ?? 0;
    $doanhThuThucNhan = $doanhThuThucNhan ?? 0;
    $thoiDiemBaoCao = $thoiDiemBaoCao ?? now();

    $doanhThuTheoThang = $doanhThuTheoThang ?? [
        'labels' => ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'],
        'values' => [0, 0, 0, 0, 0, 0],
    ];

    $tyLeTrangThaiLop = $tyLeTrangThaiLop ?? [
        'labels' => ['Chờ duyệt', 'Đã đăng', 'Chờ đóng phí', 'Đang dạy', 'Hoàn thành'],
        'values' => [0, 0, 0, 0, 0],
    ];

    $lopChoDuyets = $lopChoDuyets ?? collect();
    $thanhToanChoXacNhans = $thanhToanChoXacNhans ?? collect();
@endphp

@push('styles')
<style>
    /* CSS khi in: giấy ngang, ẩn menu và các nút bấm */
    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        .admin-sidebar,
        .admin-header,
        .dashboard-no-print {
            display: none !important;
        }

        .admin-layout {
            display: block !important;
            min-height: 0 !important;
            background: #fff !important;
        }

        .admin-main {
            display: block !important;
            width: 100% !important;
            min-height: 0 !important;
            margin: 0 !important;
        }

        .admin-content {
            min-height: 0 !important;
            padding: 0 !important;
        }

        .dashboard-report {
            width: 100% !important;
        }

        .dashboard-report .brand-card {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }

        .dashboard-report .table-responsive {
            overflow: visible !important;
        }

        .dashboard-print-heading {
            display: block !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-0 dashboard-report">
    <div class="d-flex justify-content-end mb-3 dashboard-no-print">
        {{-- Nút in báo cáo --}}
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>In báo cáo thống kê
        </button>
    </div>

    {{-- Tiêu đề chỉ hiện khi in --}}
    <div class="dashboard-print-heading d-none d-print-block mb-3">
        <h2 class="h4 fw-bold mb-1">Báo cáo thống kê tổng quan</h2>
        <p class="text-muted mb-0">
            Thời điểm xuất báo cáo: {{ $thoiDiemBaoCao->format('d/m/Y H:i') }}
        </p>
    </div>

    {{-- 1. 4 THẺ KPI TỔNG QUAN --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="brand-card shadow-sm p-4 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        {{-- Thẻ 1: tổng người dùng --}}
                        <div class="text-muted small fw-semibold mb-1">Tổng người dùng</div>
                        <h3 class="fw-bold mb-0">{{ number_format($tongNguoiDung) }}</h3>
                    </div>
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-3 pt-2 border-top small dashboard-no-print">
                    <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
                       class="text-decoration-none fw-semibold">
                        Quản lý tài khoản <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="brand-card shadow-sm p-4 h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        {{-- Thẻ 2: gia sư chờ duyệt --}}
                        <div class="text-muted small fw-semibold mb-1">Gia sư chờ duyệt</div>
                        <h3 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($giaSuChoDuyet) }}</h3>
                    </div>
                    <span class="badge bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                        <i class="bi bi-person-vcard-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-3 pt-2 border-top small dashboard-no-print">
                    <a href="{{ Route::has('admin.tutors.index') ? route('admin.tutors.index') : '#' }}"
                       class="text-decoration-none fw-semibold text-warning-emphasis">
                        Duyệt hồ sơ ngay <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="brand-card shadow-sm p-4 h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        {{-- Thẻ 3: lớp học đang mở --}}
                        <div class="text-muted small fw-semibold mb-1">Lớp học đang mở</div>
                        <h3 class="fw-bold mb-0 text-success">{{ number_format($lopDangMo) }}</h3>
                    </div>
                    <span class="badge bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-journal-bookmark-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-3 pt-2 border-top small dashboard-no-print">
                    <a href="{{ Route::has('admin.classes.index') ? route('admin.classes.index') : '#' }}"
                       class="text-decoration-none fw-semibold text-success">
                        Xem danh sách lớp <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="brand-card shadow-sm p-4 h-100 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        {{-- Thẻ 4: doanh thu thực nhận --}}
                        <div class="text-muted small fw-semibold mb-1">Doanh thu thực nhận</div>
                        <h3 class="fw-bold mb-0 text-primary">
                            {{ number_format($doanhThuThucNhan, 0, ',', '.') }} đ
                        </h3>
                    </div>
                    <span class="badge bg-info-subtle text-info-emphasis p-2 rounded-3">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </span>
                </div>
                <div class="mt-3 pt-2 border-top small dashboard-no-print">
                    <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}"
                       class="text-decoration-none fw-semibold text-info-emphasis">
                        Chi tiết thu &amp; hoàn phí <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. BIỂU ĐỒ THỐNG KÊ (CHART.JS) --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-bar-chart-fill text-primary me-2"></i>Doanh thu phí nhận lớp theo tháng
                    </h6>
                    <span class="badge bg-light text-muted border">Năm {{ date('Y') }}</span>
                </div>
                <div style="position: relative; height: 300px;">
                    {{-- Biểu đồ cột: doanh thu theo tháng --}}
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="brand-card shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-pie-chart-fill text-success me-2"></i>Tỷ lệ trạng thái lớp học
                </h6>
                <div style="position: relative; height: 300px;">
                    {{-- Biểu đồ tròn: tỷ lệ trạng thái lớp --}}
                    <canvas id="classStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CÁC VIỆC CẦN XỬ LÝ GẤP --}}
    <div class="row g-4">
        {{-- Lớp chờ duyệt --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-hourglass-split text-warning me-2"></i>Lớp học chờ duyệt
                    </h6>
                    <a href="{{ Route::has('admin.classes.index') ? route('admin.classes.index') : '#' }}"
                       class="btn btn-sm btn-outline-primary dashboard-no-print">
                        Xem tất cả
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th>Tiêu đề lớp</th>
                                <th>Học phí</th>
                                <th class="text-end dashboard-no-print">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lopChoDuyets as $lop)
                                <tr>
                                    <td class="fw-semibold">#{{ $lop->ma_lop_hoc }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $lop->tieu_de }}</div>
                                        <div class="text-muted" style="font-size: 0.78rem;">
                                            {{ $lop->monHoc?->ten_mon_hoc ?? '—' }} · {{ $lop->khoi_lop }}
                                        </div>
                                    </td>
                                    <td class="text-danger fw-semibold text-nowrap">
                                        {{ number_format($lop->muc_gia, 0, ',', '.') }} đ
                                    </td>
                                    <td class="text-end dashboard-no-print">
                                        <a href="{{ Route::has('admin.classes.index') ? route('admin.classes.index') : '#' }}"
                                           class="btn btn-sm btn-primary">
                                            Duyệt
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Không có lớp học nào đang chờ duyệt.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Biên lai thanh toán chờ xác nhận --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-receipt-cutoff text-danger me-2"></i>Biên lai chờ xác nhận
                    </h6>
                    <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}"
                       class="btn btn-sm btn-outline-primary dashboard-no-print">
                        Xem tất cả
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã GD</th>
                                <th>Gia sư / Lớp</th>
                                <th>Số tiền</th>
                                <th class="text-end dashboard-no-print">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($thanhToanChoXacNhans as $gd)
                                <tr>
                                    <td class="fw-semibold">#{{ $gd->ma_thanh_toan }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $gd->giaSu?->ho_ten ?? '—' }}</div>
                                        <div class="text-muted" style="font-size: 0.78rem;">
                                            Lớp #{{ $gd->ma_lop_hoc }}
                                        </div>
                                    </td>
                                    <td class="text-success fw-semibold text-nowrap">
                                        {{ number_format($gd->so_tien, 0, ',', '.') }} đ
                                    </td>
                                    <td class="text-end dashboard-no-print">
                                        <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}"
                                           class="btn btn-sm btn-success">
                                            Xác nhận
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Không có biên lai thanh toán nào chờ xác nhận.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js" integrity="sha384-tgbB5AKnszdcfwcZtTfuhR3Ko1XZdlDfsLtkxiiAZiVkkXCkFmp+FQFh+V/UTo54" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Chuyển dữ liệu từ PHP sang JavaScript để vẽ biểu đồ
    const revenueData = @json($doanhThuTheoThang);
    const statusData  = @json($tyLeTrangThaiLop);

    // 1. Biểu đồ doanh thu theo tháng
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: revenueData.labels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: revenueData.values,
                    backgroundColor: 'rgba(29, 78, 216, 0.8)',
                    borderColor: '#1d4ed8',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => value.toLocaleString('vi-VN') + ' đ'
                        }
                    }
                }
            }
        });
    }

    // 2. Biểu đồ tỷ lệ trạng thái lớp học
    const statusCtx = document.getElementById('classStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.values,
                    backgroundColor: ['#f59e0b', '#3b82f6', '#06b6d4', '#10b981', '#64748b'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush