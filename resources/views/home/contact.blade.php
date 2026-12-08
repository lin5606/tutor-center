 @extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/contact.css') }}">
@endpush

@section('title', 'Liên hệ')

@section('content')
<div class="contact-page">
    <div class="container">
        <div class="contact-card">

            <div class="contact-heading">
                <span class="section-label">EDUCONNECT LUÔN SẴN SÀNG HỖ TRỢ</span>
                <h1>Liên hệ với chúng tôi</h1>
                <p>
                    Hãy để lại thông tin và yêu cầu của bạn.
                    EduConnect sẽ liên hệ bạn trong thời gian sớm nhất.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST">
                @csrf

                <div class="contact-form-grid">

                    <div class="contact-field">
                        <label for="ho_ten">Họ và tên<span>*</span></label>
                        <input type="text" id="ho_ten" name="ho_ten"
                               value="{{ old('ho_ten') }}"
                               placeholder="Nhập họ và tên của bạn" required>
                    </div>

                    <div class="contact-field">
                        <label for="so_dien_thoai">
                            Số điện thoại <span>*</span>
                        </label>
                        <input type="tel" id="so_dien_thoai" name="so_dien_thoai"
                               value="{{ old('so_dien_thoai') }}"
                               placeholder="Nhập số điện thoại" required>
                    </div>

                    <div class="contact-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="Nhập địa chỉ email">
                    </div>

                    <div class="contact-field">
                        <label>Bạn là<span>*</span></label>

                        <div class="contact-role-options">
                            <label class="contact-role">
                                <input type="radio" name="doi_tuong"
                                       value="phu_huynh"
                                       {{ old('doi_tuong') == 'phu_huynh' ? 'checked' : '' }}
                                       required>
                                <span>
                                    <i class="bi bi-people"></i>
                                    Phụ huynh
                                </span>
                            </label>

                            <label class="contact-role">
                                <input type="radio" name="doi_tuong"
                                       value="gia_su"
                                       {{ old('doi_tuong') == 'gia_su' ? 'checked' : '' }}>
                                <span>
                                    <i class="bi bi-person-workspace"></i>
                                    Gia sư
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="contact-field contact-field-full">
                        <label for="yeu_cau">Nội dung yêu cầu<span>*</span></label>
                        <textarea id="yeu_cau" name="yeu_cau" rows="5"
                                  placeholder="Hãy chia sẻ điều bạn cần EduConnect hỗ trợ..."
                                  required>{{ old('yeu_cau') }}</textarea>
                    </div>

                </div>

                <div class="contact-submit">
                    <button type="submit" class="btn-contact-submit">
                        Gửi yêu cầu tư vấn
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection