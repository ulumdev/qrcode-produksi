<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StockNotification extends Notification
{
    use Queueable;

    protected $message;

    /**
     * Buat notifikasi baru
     */
    public function __construct($message)
    {
        $this->message = $message;
    }

    /**
     * Channel notifikasi
     */
    public function via($notifiable)
    {
        return ['database']; // Bisa ditambah 'mail', 'broadcast' jika perlu
    }

    /**
     * Simpan ke database
     */
    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
        ];
    }
}
