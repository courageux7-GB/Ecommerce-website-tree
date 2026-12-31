<?php

use App\Models\Setting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:test {to?}', function (?string $to = null) {
    $recipient = $to ?: Setting::getValue('company_email', config('mail.from.address', 'infomariofelix@gmail.com'));

    $this->info('Mailer : '.config('mail.default'));
    $this->info('Host   : '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port').' (scheme: '.(config('mail.mailers.smtp.scheme') ?: 'none').')');
    $this->info('User   : '.config('mail.mailers.smtp.username'));
    $this->info('From   : '.config('mail.from.address'));
    $this->info('To     : '.$recipient);

    try {
        Mail::raw(
            "Olá,\n\nEste é um e-mail de teste enviado a partir de mario-felix.com.\nO envio SMTP está operacional!",
            function ($message) use ($recipient) {
                $message->to($recipient)->subject('Teste SMTP — Mário & Félix');
            }
        );
        $this->info('MAIL_OK — E-mail enviado com sucesso para '.$recipient);
    } catch (Throwable $e) {
        $this->error('MAIL_ERROR: '.$e->getMessage());

        return 1;
    }

    return 0;
})->purpose('Send a real test email and display exact SMTP diagnostics');
