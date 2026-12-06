
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/core_values.css') }}">
@endpush

@section('content')

<link rel="stylesheet" href="{{ asset('css/core_values.css') }}">

<div class="core-values">

    <!-- Tiêu đề -->
    <div class="core-header">
        <span class="subtitle">Về chúng tôi</span>

        <h1>Giá Trị Cốt Lõi</h1>

        <p>
            Sáu giá trị nền tảng định hướng mọi hoạt động của trung tâm,
            góp phần xây dựng môi trường kết nối gia sư và học viên
            chuyên nghiệp, an toàn và hiệu quả.
        </p>
    </div>

    <!-- Giới thiệu -->
    <div class="core-intro">
        <h2>Kim chỉ nam trong mọi hoạt động</h2>

        <p>
            Chúng tôi hướng đến việc xây dựng một nền tảng kết nối gia sư
            và học viên đáng tin cậy, nơi chất lượng giảng dạy được đặt lên
            hàng đầu, quyền lợi của các bên được đảm bảo và mỗi quá trình
            học tập đều nhận được sự hỗ trợ tận tâm từ trung tâm.
        </p>
    </div>

    <!-- Danh sách giá trị cốt lõi -->
    <div class="core-grid">

        <!-- 1. Chất lượng -->
        <div class="core-card">
            <div class="core-icon">🎓</div>

            <h3>1. Chất lượng (Quality)</h3>

            <p>
                Đặt chất lượng giảng dạy lên hàng đầu thông qua quy trình
                kiểm duyệt hồ sơ, xác minh bằng cấp, kinh nghiệm và
                chuyên môn của gia sư trước khi được phép nhận lớp.
            </p>
        </div>

        <!-- 2. Uy tín và minh bạch -->
        <div class="core-card">
            <div class="core-icon">🤝</div>

            <h3>2. Uy tín và minh bạch (Trust & Transparency)</h3>

            <p>
                Công khai thông tin cần thiết về gia sư, lớp học,
                mức học phí và phí nhận lớp. Minh bạch trong quy trình
                ứng tuyển, giao lớp, thanh toán và hoàn phí.
            </p>
        </div>

        <!-- 3. An toàn và bảo mật -->
        <div class="core-card">
            <div class="core-icon">🔒</div>

            <h3>3. An toàn và bảo mật (Safety & Privacy)</h3>

            <p>
                Bảo vệ thông tin cá nhân của phụ huynh, học viên và gia sư.
                Kiểm soát quyền truy cập dữ liệu, đặc biệt là địa chỉ nhà
                và thông tin liên hệ riêng tư.
            </p>
        </div>

        <!-- 4. Phù hợp và cá nhân hóa -->
        <div class="core-card">
            <div class="core-icon">🎯</div>

            <h3>4. Phù hợp và cá nhân hóa (Personalization)</h3>

            <p>
                Kết nối đúng gia sư với nhu cầu học tập thông qua bộ lọc
                môn học, khối lớp, khu vực, mức giá và lịch học,
                đáp ứng điều kiện riêng của từng học viên.
            </p>
        </div>

        <!-- 5. Hiệu quả và phát triển -->
        <div class="core-card">
            <div class="core-icon">📈</div>

            <h3>5. Hiệu quả và phát triển (Effectiveness & Growth)</h3>

            <p>
                Hướng đến kết quả học tập thực tế, tạo điều kiện để
                học viên tiến bộ, gia sư phát triển chuyên môn và
                phụ huynh dễ dàng theo dõi quá trình học.
            </p>
        </div>

        <!-- 6. Trách nhiệm và tận tâm -->
        <div class="core-card">
            <div class="core-icon">❤️</div>

            <h3>6. Trách nhiệm và tận tâm (Responsibility & Dedication)</h3>

            <p>
                Đề cao trách nhiệm của trung tâm trong kiểm duyệt,
                phân phối lớp, hỗ trợ thanh toán, xử lý khiếu nại
                và giải quyết các vấn đề phát sinh trong quá trình học.
            </p>
        </div>

    </div>

    <!-- Thông điệp cuối trang -->
    <div class="core-message">
        <h2>Cùng xây dựng hành trình học tập tốt đẹp hơn</h2>

        <p>
            Sáu giá trị cốt lõi là nền tảng để trung tâm không ngừng
            hoàn thiện chất lượng dịch vụ, kết nối đúng nhu cầu và
            đồng hành cùng phụ huynh, học viên và gia sư.
        </p>
    </div>

</div>

@endsection
