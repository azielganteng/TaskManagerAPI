<?php

namespace App\Http\Traits;

use App\Exceptions\ApiException;
use Illuminate\Http\JsonResponse;
use Throwable;

// Trait berisi helper untuk membangun response JSON yang konsisten di seluruh API
trait ApiResponse
{
    // Membangun response JSON untuk kasus berhasil
    protected function successResponse(string $message, mixed $data = null, int $status = 200, array $extra = []): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload + $extra, $status);
    }

    // Membangun response JSON untuk kasus gagal
    protected function errorResponse(string $message, int $status = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }

    // Menjalankan aksi dan mengubah exception yang tidak terduga menjadi response error 500
    protected function tryOrFail(callable $action, string $message = 'internal server error'): JsonResponse
    {
        try {
            return $action();
        } catch (ApiException $e) {
            return $this->errorResponse($e->getMessage(), $e->status());
        } catch (Throwable $e) {
            report($e);

            return $this->errorResponse($message);
        }
    }
}
