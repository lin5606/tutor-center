<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu giao lớp #{{ $lopHoc->ma_lop_hoc }}</title>
    <style>
        body {
            color: #222;
            font: 15px/1.5 Arial, sans-serif;
            margin: 32px auto;
            max-width: 800px;
            padding: 0 24px;
        }

        h1 {
            font-size: 24px;
            margin: 0;
            text-align: center;
        }

        .subtitle,
        .muted {
            color: #666;
        }

        .subtitle {
            margin: 4px 0 24px;
            text-align: center;
        }

        .section {
            border: 1px solid #bbb;
            margin: 16px 0;
            padding: 16px 20px;
        }

        .section h2 {
            font-size: 17px;
            margin: 0 0 12px;
        }

        .detail {
            display: grid;
            gap: 8px 20px;
            grid-template-columns: 1fr 1fr;
        }

        .detail p {
            margin: 0;
        }

        .actions {
            margin: 20px 0;
            text-align: center;
        }

        button {
            cursor: pointer;
            padding: 9px 18px;
        }

        @media print {
            body {
                margin: 0;
                max-width: none;
                padding: 0;
            }

            .section {
                break-inside: avoid;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>PHIẾU GIAO LỚP</h1>
        <p class="subtitle">Trung tâm gia sư · Mã lớp #L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }}</p>

        <section class="section">
            <h2>Thông tin lớp học</h2>
            <div class="detail">
                <p><strong>Tên lớp:</strong> {{ $lopHoc->tieu_de }}</p>
                <p><strong>Môn học:</strong> {{ $lopHoc->monHoc?->ten_mon_hoc ?? '—' }}</p>
                <p><strong>Khối lớp:</strong> {{ $lopHoc->khoi_lop }}</p>
                <p><strong>Hình thức:</strong> {{ $lopHoc->hinh_thuc_day->label() }}</p>
                <p><strong>Khu vực:</strong> {{ $lopHoc->quan_huyen ?: '—' }}</p>
                <p>
                    <strong>Mức học phí:</strong>
                    {{ number_format((float) $lopHoc->muc_gia, 0, ',', '.') }} {{ $lopHoc->don_vi_gia->label() }}
                </p>
                <p><strong>Trạng thái lớp:</strong> {{ $lopHoc->trang_thai->label() }}</p>
                <p><strong>Ngày lập phiếu:</strong> {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            @if ($lopHoc->yeu_cau_them)
                <p class="mt-3 mb-0"><strong>Yêu cầu thêm:</strong> {{ $lopHoc->yeu_cau_them }}</p>
            @endif
        </section>

        <section class="section">
            <h2>Thông tin phụ huynh và gia sư</h2>
            <div class="detail">
                <p><strong>Phụ huynh:</strong> {{ $lopHoc->phuHuynh?->ho_ten ?? '—' }}</p>
                <p><strong>Điện thoại:</strong> {{ $lopHoc->phuHuynh?->so_dien_thoai ?? '—' }}</p>
                <p><strong>Gia sư:</strong> {{ $lopHoc->giaSuDuocGiao?->ho_ten ?? '—' }}</p>
                <p><strong>Điện thoại:</strong> {{ $lopHoc->giaSuDuocGiao?->so_dien_thoai ?? '—' }}</p>
            </div>
        </section>

        <section class="section">
            <h2>Lịch học và phí nhận lớp</h2>
            @forelse ($lopHoc->lichHocs as $lichHoc)
                <p>
                    {{ $lichHoc->thu_trong_tuan->label() }},
                    {{ substr($lichHoc->gio_bat_dau, 0, 5) }}–{{ substr($lichHoc->gio_ket_thuc, 0, 5) }}
                </p>
            @empty
                <p class="muted">Chưa cập nhật lịch học.</p>
            @endforelse
            <p class="mb-0">
                <strong>Phí nhận lớp:</strong>
                @if ($phieuThu)
                    {{ number_format((float) $phieuThu->so_tien, 0, ',', '.') }} đ
                    <span class="muted">({{ $phieuThu->trang_thai->label() }})</span>
                @else
                    —
                @endif
            </p>
        </section>

        <div class="actions">
            <button type="button" onclick="window.print()">In phiếu</button>
        </div>
    </main>
</body>
</html>
