<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SystemNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $message,
        public readonly string $url,
        public readonly ?string $deadline = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $data = [
            'message' => $this->message,
            'url' => $this->url,
        ];

        if ($this->deadline !== null) {
            $data['deadline'] = $this->deadline;
        }

        return $data;
    }
}
