<?php

namespace App\Notifications;

use App\Services\OtpService;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KodeOtp extends Notification
{
    public function __construct(private string $kode, private string $tujuan)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $reset = $this->tujuan === OtpService::RESET_PASSWORD;

        return (new MailMessage)
            ->subject($reset ? 'Kode reset password Borang Digital' : 'Kode verifikasi email Borang Digital')
            ->greeting('Assalamualaikum,')
            ->line($reset
                ? 'Gunakan kode berikut untuk membuat password baru:'
                : 'Gunakan kode berikut untuk memverifikasi alamat email ini:')
            ->line('**' . $this->kode . '**')
            ->line('Kode berlaku ' . OtpService::BERLAKU_MENIT . ' menit dan hanya bisa dipakai satu kali. Jangan berikan kode ini kepada siapa pun.')
            ->line('Jika Anda tidak memintanya, abaikan email ini.')
            ->salutation('Borang Digital IPM');
    }
}
