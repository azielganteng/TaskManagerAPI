<?php

namespace App\Http\Middleware;

use App\Models\Task;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Class Middleware untuk memverifikasi kepemilikan dan hak akses user terhadap data Task
class TaskMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Fungsi utama middleware yang memproses dan memeriksa request HTTP yang masuk
    public function handle(Request $request, Closure $next): Response
    {
        $userId = Auth::id();

        if ($userId === null) {
            throw new AuthenticationException('Unauthenticated.');
        }

        // 1. Mengambil ID task dari parameter rute URL dan mencari datanya di database.
        // Kegagalan pencarian dilempar sebagai ModelNotFoundException dan dirender sebagai 404
        // oleh exception handler, sementara error lain (misal koneksi database) tetap dipropagasi.
        $task = Task::query()->find($request->route('task'));

        if ($task === null) {
            throw (new ModelNotFoundException)->setModel(Task::class, [$request->route('task')]);
        }

        // 2. Memeriksa apakah user_id pada task tidak cocok dengan ID user yang sedang login
        if ((int) $task->user_id !== $userId) {
            // Melempar AuthorizationException yang dirender sebagai 403 (Forbidden)
            throw new AuthorizationException('You are not authorized to access this task');
        }

        // 3. Jika pemeriksaan berhasil (task ditemukan dan milik user yang sedang login),
        // izinkan request untuk dilanjutkan ke proses/controller berikutnya
        return $next($request);
    }
}
