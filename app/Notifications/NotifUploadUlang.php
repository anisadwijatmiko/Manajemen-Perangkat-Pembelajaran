<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NotifUploadUlang extends Notification
{
    use Queueable;

    protected $perangkat;
    protected $guruNama;

    public function __construct($perangkat, $guruNama)
    {
        $this->perangkat = $perangkat;
        $this->guruNama = $guruNama;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url('/perangkat/jenis/' . $this->perangkat->jenisID . '/mapel/' . $this->perangkat->guru_mapelID);
        
        return (new MailMessage)
            ->subject('🟡 Perangkat Pembelajaran - Upload Ulang')
            ->markdown('emails.notif-upload-ulang', [
                'userName' => $notifiable->name,
                'guruNama' => $this->guruNama,
                'perangkat' => $this->perangkat,
                'url' => $url
            ]);
    }
}