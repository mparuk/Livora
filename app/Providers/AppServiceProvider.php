<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

        $previousHandler = set_error_handler(function (int $level, string $message, string $file = '', int $line = 0) use (&$previousHandler) {
            if (($level & (E_DEPRECATED | E_USER_DEPRECATED)) !== 0 || str_contains($message, 'will be required in PHP 9.0')) {
                return true;
            }

            return $previousHandler ? $previousHandler($level, $message, $file, $line) : false;
        });

        Password::defaults(fn () => Password::min(8));
    }
}
