<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class VerifyEmailIndonesian extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $otp = (string) random_int(100000, 999999);

        Cache::put('email_verify_otp:'.$notifiable->getKey(), [
            'hash' => Hash::make($otp),
            'attempts' => 0,
        ], now()->addMinutes(15));

        return (new MailMessage)
            ->subject('Verifikasi Alamat Email - Unit Gakkum Satlantas Polres Bogor')
            ->greeting('Halo, '.$notifiable->name)
            ->line('Terima kasih telah mendaftar pada Sistem Pengajuan dan Penerbitan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas.')
            ->line('Kode Verifikasi Email Anda (berlaku 15 menit): **'.$otp.'**')
            ->line('Anda dapat memasukkan kode 6 digit di atas pada halaman verifikasi, atau klik tombol di bawah ini jika membuka email dari perangkat yang sama:')
            ->action('Verifikasi Email Saya', $verificationUrl)
            ->line('Jika Anda tidak merasa mendaftar pada layanan ini, abaikan email ini.')
            ->salutation('Hormat kami, Unit Gakkum Satlantas Polres Bogor');
    }
}
