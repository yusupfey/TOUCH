<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:check {email?}', function (): void {
    $mailer = config('mail.default');

    $this->info('Mailer aktif: '.$mailer);

    if ($mailer === 'log') {
        $this->warn('Mode development: email (termasuk tautan verifikasi) ditulis ke storage/logs/laravel.log.');
        $this->line('Isi MAIL_USERNAME dan MAIL_PASSWORD di .env untuk mengirim lewat Gmail SMTP.');
    } else {
        $this->line('Host     : '.config('mail.mailers.smtp.host'));
        $this->line('Port     : '.config('mail.mailers.smtp.port'));
        $this->line('Encryption: '.config('mail.mailers.smtp.encryption'));
        $this->line('Username : '.config('mail.mailers.smtp.username'));
        $this->line('From     : '.config('mail.from.address'));
        $this->line('Password : '.(filled(config('mail.mailers.smtp.password')) ? 'terisi (tidak ditampilkan)' : 'KOSONG'));
    }

    $email = $this->argument('email');

    if (! $email) {
        $this->line('Gunakan: php artisan mail:check nama@gmail.com untuk mengirim email uji.');

        return;
    }

    try {
        Mail::raw('Ini email uji dari TOUCH. Jika Anda menerima ini, konfigurasi Gmail sudah benar.',
            fn ($message) => $message->to($email)->subject('Tes email TOUCH'));

        $this->info($mailer === 'log'
            ? 'Email uji ditulis ke log (mode development).'
            : 'Email uji berhasil dikirim ke '.$email);
    } catch (\Throwable $exception) {
        $this->error('Gagal mengirim email: '.$exception->getMessage());
    }
})->purpose('Cek konfigurasi email dan kirim email uji');
