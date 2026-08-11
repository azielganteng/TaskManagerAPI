<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\TaskRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    // Fungsi register() pada Service Provider (dijalankan saat aplikasi meregistrasikan layanan ke Service Container)
public function register(): void
{
    // Mengikat (binding) TaskRepositoryInterface dengan kelas konkrit TaskRepository
    // Sehingga saat Interface dipanggil di Controller/Service, Laravel otomatis menyisipkan TaskRepository (Dependency Injection)
    $this->app->bind(
        TaskRepositoryInterface::class,
        TaskRepository::class
    );
}
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perMinute(5)->by((string) $request->input('email')),
            ];
        });
    }
}
