<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Tempat untuk mendaftarkan binding atau singleton ke container.
        // Contoh: $this->app->singleton(MyService::class, fn() => new MyService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | EventServiceProvider Logic
        |--------------------------------------------------------------------------
        | Daftarkan event & listener secara manual bila dibutuhkan.
        */
        Event::listen('user.registered', function ($event) {
            Log::info('User baru terdaftar', [
                'user' => $event->user ?? null,
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | AuthServiceProvider Logic
        |--------------------------------------------------------------------------
        | Definisikan Gate (izin akses) untuk autentikasi.
        */
        Gate::define('admin', function ($user) {
            return property_exists($user, 'is_admin') && $user->is_admin === true;
        });

        /*
        |--------------------------------------------------------------------------
        | RouteServiceProvider Logic
        |--------------------------------------------------------------------------
        | Daftarkan route utama aplikasi di sini.
        */
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));
    }
}