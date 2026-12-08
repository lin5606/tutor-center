<?php

namespace App\Http\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $thongTin;

    public function __construct($thongTin)
    {
        $this->thongTin = $thongTin;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Yêu cầu tư vấn từ EduConnect',
            replyTo: !empty($this->thongTin['email'])
                ? [$this->thongTin['email']]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '
                <h2>Yêu cầu tư vấn từ EduConnect</h2>
                <p><strong>Họ và tên:</strong> ' . e($this->thongTin['ho_ten']) . '</p>
                <p><strong>Số điện thoại:</strong> ' . e($this->thongTin['so_dien_thoai']) . '</p>
                <p><strong>Email:</strong> ' . e($this->thongTin['email'] ?? 'Không cung cấp') . '</p>
                <p><strong>Đối tượng:</strong> ' . e($this->thongTin['doi_tuong'] === 'phu_huynh' ? 'Phụ huynh' : 'Gia sư') . '</p>
                <p><strong>Nội dung yêu cầu:</strong></p>
                <p>' . nl2br(e($this->thongTin['yeu_cau'])) . '</p>
            '
        );
    }

    public function attachments(): array
    {
        return [];
    }
}