<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NotifRevisi extends Notification
{
    use Queueable;

    protected $perangkat;
    protected $status;
    protected $catatan;

    public function __construct($perangkat, $status, $catatan)
    {
        $this->perangkat = $perangkat;
        $this->status = $status;
        $this->catatan = $catatan;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url('/perangkat/jenis/' . $this->perangkat->jenisID . '/mapel/' . $this->perangkat->guru_mapelID);
        
        return (new MailMessage)
            ->subject('📋 Perangkat Pembelajaran - ' . ($this->status == 'perbaikan' ? 'Perlu Perbaikan' : 'Update Status'))
            ->markdown('emails.notif-revisi', [
                'userName' => $notifiable->name,
                'perangkat' => $this->perangkat,
                'status' => $this->status,
                'catatan' => $this->catatan,
                'url' => $url
            ]);
    }
}