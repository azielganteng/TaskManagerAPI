<?php

namespace App\Http\Middleware;

use App\Http\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;

// Class Middleware untuk memverifikasi kepemilikan dan hak akses user terhadap data Task
class TaskMiddleware
{
    use ApiResponse;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Fungsi utama middleware yang memproses dan memeriksa request HTTP yang masuk
    public function handle(Request $request, Closure $next)
    {
        try {
            // 1. Mengambil ID task dari parameter rute URL dan mencari datanya di database
            // Jika data tidak ditemukan, otomatis melemparkan ModelNotFoundException
            $task = Task::findOrFail($request->route('task'));

            // 2. Memeriksa apakah user_id pada task tidak cocok dengan ID user yang sedang login
            if($task && (int)$task->user_id !== Auth::id()){
                // Mengembalikan response JSON error 403 (Forbidden) jika user mencoba mengakses task milik orang lain
                return $this->errorResponse('You are not authorized to access this task', 403);
            }
        } catch(ModelNotFoundException ){
            // 3. Menangkap Exception jika task tidak ditemukan di database
            // Mengembalikan response JSON error 404 (Not Found)
            return $this->errorResponse('Task not found', 404);
        }

        // 4. Jika pemeriksaan berhasil (task ditemukan dan milik user yang sedang login),
        // izinkan request untuk dilanjutkan ke proses/controller berikutnya
        return $next($request);
    }
}
