<?php

namespace App\Providers;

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
        //
    }
}
