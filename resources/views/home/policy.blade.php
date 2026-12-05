@extends('layouts.app')

@section('title', 'Chính sách trung tâm')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .policy-banner {
        background-color: var(--brand-primary, #1d4ed8);
        color: #ffffff;
        border-radius: 0 0 24px 24px;
    }
    .brand-card {
        background-color: #ffffff;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 14px;
        color: #0f172a;
    }
</style>

<div class="policy-banner py-5 mb-5">
    <div class="container text-center py-2">
        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-shield-check me-1"></i> MINH BẠCH — BẢO MẬT — AN TOÀN
        </span>
        <h1 class="fw-bold mb-2">Chính sách &amp; Quy định Trung tâm</h1>
        <p class="opacity-75 mb-0 mx-auto" style="max-width: 680px;">
            Quy chuẩn kiểm duyệt hồ sơ gia sư, bảo mật thông tin phụ huynh và chính sách thu phí – hoàn phí rõ ràng.
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        {{-- 1. Phụ huynh --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3 pb-2" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <span class="badge bg-primary p-2 rounded-3">
                        <i class="bi bi-house-heart-fill fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0">1. Chính sách cho Phụ huynh &amp; Học viên</h5>
                </div>
                <ul class="text-muted small mb-0 ps-3">
                    <li class="mb-2">Miễn phí 100% chi phí đăng tin tìm gia sư và tư vấn chọn gia sư phù hợp.</li>
                    <li class="mb-2">Địa chỉ nhà riêng và số điện thoại được bảo mật tuyệt đối trên các trang công khai, chỉ mở khóa khi lớp chuyển sang trạng thái <span class="badge bg-success">Đang dạy</span>.</li>
                    <li class="mb-2">Phụ huynh có quyền chỉnh sửa hoặc hủy yêu cầu khi lớp chưa bàn giao gia sư.</li>
                    <li>Có quyền đánh giá chất lượng giảng dạy từ 1–5 sao kèm nhận xét sau khi lớp đi vào hoạt động.</li>
                </ul>
            </div>
        </div>

        {{-- 2. Gia sư --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3 pb-2" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <span class="badge bg-success p-2 rounded-3">
                        <i class="bi bi-person-vcard-fill fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0">2. Chính sách cho Gia sư</h5>
                </div>
                <ul class="text-muted small mb-0 ps-3">
                    <li class="mb-2">Gia sư cần hoàn thiện hồ sơ năng lực và tải ảnh minh chứng (CCCD, thẻ sinh viên hoặc bằng cấp) để trung tâm kiểm duyệt trước khi ứng tuyển.</li>
                    <li class="mb-2">Phí nhận lớp dao động từ <strong class="text-danger">30% – 40%</strong> tháng lương đầu tiên và được niêm yết rõ khi lớp ở trạng thái <span class="badge bg-info text-dark">Chờ đóng phí</span>.</li>
                    <li class="mb-2">Gia sư có quyền rút đơn ứng tuyển khi đơn còn ở trạng thái <span class="badge bg-warning text-dark">Chờ duyệt</span>.</li>
                    <li>Hệ thống hỗ trợ linh hoạt cả hai hình thức: <span class="badge bg-success">Dạy tại nhà</span> và <span class="badge bg-info text-dark">Dạy trực tuyến</span>.</li>
                </ul>
            </div>
        </div>

        {{-- 3. Hoàn phí --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3 pb-2" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <span class="badge bg-warning text-dark p-2 rounded-3">
                        <i class="bi bi-arrow-counterclockwise fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0">3. Chính sách Hoàn phí nhận lớp</h5>
                </div>
                <ul class="text-muted small mb-0 ps-3">
                    <li class="mb-2"><strong class="text-success">Hoàn 100% phí nhận lớp:</strong> Khi phụ huynh hủy lớp trước buổi dạy đầu tiên hoặc thông tin lớp sai lệch hoàn toàn so với mô tả.</li>
                    <li class="mb-2"><strong class="text-primary">Hoàn một phần phí:</strong> Nếu lớp tạm dừng sau 1–2 tuần vì lý do khách quan từ phía gia đình học viên, mức hoàn tính theo số buổi thực tế.</li>
                    <li><strong class="text-danger">Không hoàn phí:</strong> Trường hợp gia sư tự ý bỏ lớp, vi phạm tác phong sư phạm hoặc cung cấp minh chứng giả mạo.</li>
                </ul>
            </div>
        </div>

        {{-- 4. Cam kết bảo mật thông tin khách hàng --}}
        <div class="col-lg-6">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3 pb-2" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <span class="badge bg-dark p-2 rounded-3">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0">4. Cam kết Bảo mật thông tin khách hàng</h5>
                </div>
                <ul class="text-muted small mb-0 ps-3">
                    <li class="mb-2"><strong class="text-success">Đúng mục đích sử dụng:</strong> Thông tin cá nhân (họ tên, số điện thoại, email, địa chỉ) chỉ phục vụ việc kết nối lớp học và chăm sóc khách hàng, tuyệt đối không mua bán hay chia sẻ cho bên thứ ba.</li>
                    <li class="mb-2"><strong class="text-primary">Bảo vệ thông tin riêng tư của Phụ huynh:</strong> Địa chỉ nhà cụ thể và số điện thoại luôn được ẩn trên các trang công khai, chỉ cung cấp cho duy nhất gia sư đã được xác minh và chốt nhận lớp.</li>
                    <li class="mb-2"><strong class="text-danger">Bảo mật hồ sơ Gia sư:</strong> Ảnh CCCD, thẻ sinh viên và bằng cấp chỉ dùng cho bộ phận kiểm duyệt nội bộ của trung tâm, không hiển thị công khai ra bên ngoài.</li>
                    <li><strong class="text-warning-emphasis">Quyền kiểm soát thông tin:</strong> Tài khoản khách hàng được bảo vệ nghiêm ngặt; Phụ huynh và Gia sư có quyền cập nhật thông tin cá nhân hoặc yêu cầu hỗ trợ khi phát hiện bất thường.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection