<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $expire = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

            return (new MailMessage)
                ->subject('Reset Password - SatwaCare Clinic')
                ->greeting('Halo, ' . ($notifiable->name ?? 'Pengguna') . '!')
                ->line('Kami menerima permintaan untuk mengatur ulang password akun Sistem Rekam Medis SatwaCare Clinic Anda.')
                ->action('Buat Password Baru', $url)
                ->line('Tautan reset password ini berlaku selama ' . $expire . ' menit.')
                ->line('Jika Anda tidak merasa meminta reset password, abaikan saja email ini.')
                ->salutation("Salam hangat,\nSatwaCare Clinic");
        });
    }
}
