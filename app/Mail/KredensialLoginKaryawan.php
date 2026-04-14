<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KredensialLoginKaryawan extends Mailable
{
    use Queueable, SerializesModels;

    public $karyawan;
    public $password;
    public $loginUrl;

    public function __construct($karyawan, $password)
    {
        $this->karyawan = $karyawan;
        $this->password = $password;
        $this->loginUrl = url('/login');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Informasi Masuk Akun - Manajemen Perangkat Pembelajaran',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kredensial-login-karyawan', // PASTIKAN INI BENAR!
        );
    }

    public function attachments(): array
    {
        return [];
    }
}