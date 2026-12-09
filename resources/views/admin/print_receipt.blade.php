<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $loai }} {{ $maPhieu }}</title>
    <style>
        body { color: #222; font: 16px/1.5 Arial, sans-serif; margin: 32px auto; max-width: 720px; padding: 0 24px; }
        h1 { font-size: 24px; margin-bottom: 4px; }
        .receipt { border: 1px solid #bbb; padding: 28px; }
        .muted { color: #666; }
        .amount { font-size: 22px; font-weight: 700; }
        .actions { margin: 20px 0; }
        button { cursor: pointer; padding: 8px 16px; }
        @media print {
            body { margin: 0; max-width: none; padding: 0; }
            .receipt { border: 0; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <main class="receipt">
        <h1>{{ $loai }}</h1>
        <p class="muted">Trung tâm gia sư</p>
        <hr>
        <p><strong>Mã biên nhận:</strong> {{ $maPhieu }}</p>
        <p><strong>Mã giao dịch:</strong> {{ $maGiaoDich ?: '—' }}</p>
        <p><strong>Lớp học:</strong> {{ $lopHoc }}</p>
        <p><strong>Phụ huynh:</strong> {{ $phuHuynh }}</p>
        <p><strong>Gia sư:</strong> {{ $giaSu }}</p>
        <p><strong>Ngày giao dịch:</strong> {{ $ngay ? \Illuminate\Support\Carbon::parse($ngay)->format('d/m/Y H:i') : '—' }}</p>
        @if ($lyDo)
            <p><strong>Lý do hoàn phí:</strong> {{ $lyDo }}</p>
        @endif
        <p><strong>Trạng thái:</strong> {{ $trangThai }}</p>
        <p class="amount">Số tiền: {{ number_format($soTien, 0, ',', '.') }} đ</p>
        <div class="actions">
            <button type="button" onclick="window.print()">In biên nhận</button>
        </div>
    </main>
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
