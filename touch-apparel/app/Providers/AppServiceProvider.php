<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /*
         * config/fortify.php dimiliki uid 82 (read-only) di environment ini.
         * FortifyServiceProvider::register() menjalankan mergeConfigFrom,
         * sehingga nilai yang kita set di sini tetap menang.
         */
        $features = config('fortify.features', []);

        if (! in_array('email-verification', $features, true)) {
            $features[] = 'email-verification';
            config(['fortify.features' => $features]);
        }

        // Gmail SMTP dipakai jika kredensial tersedia; otherwise log untuk development.
        if (! filled(env('MAIL_USERNAME'))) {
            config(['mail.default' => 'log']);
        }
    }

    public function boot(): void
    {
        // FortifyServiceProvider yang lama hanya mengikat loginView.
        // Ikat view lainnya di sini agar register & verifikasi dapat dirender.
        Fortify::registerView('auth.register');
        Fortify::verifyEmailView('auth.verify-email');
        Fortify::requestPasswordResetLinkView('auth.forgot-password');
        Fortify::resetPasswordView('auth.reset-password');

        Gate::define('admin', fn (User $user): bool => $user->role === 'admin' && $user->is_active);

        Gate::define('member', fn (User $user): bool => $user->is_active);
    }
}
