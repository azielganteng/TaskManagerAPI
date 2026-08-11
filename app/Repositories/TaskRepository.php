<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

// Class Implementasi dari TaskRepositoryInterface (Repository Pattern)
// Bertugas menangani kueri database (Eloquent) secara langsung ke tabel 'tasks'
class TaskRepository implements TaskRepositoryInterface
{
    // Fungsi untuk mengambil semua daftar tugas milik user tertentu berdasarkan ID User
    public function getAllTasks(int $userId): Collection
    {
        // Mengambil semua data task yang memiliki 'user_id' sesuai parameter
        return Task::query()->where('user_id', $userId)->get();
    }

    // Fungsi untuk mengambil satu detail tugas berdasarkan ID
    public function getTaskById(int $id): Task
    {
        // Mencari data task berdasarkan ID (otomatis melempar error 404 jika tidak ditemukan)
        return Task::findOrFail($id);
    }

    // Fungsi untuk memproses pembuatan dan penyimpanan data tugas baru
    public function createTask(array $data): Task
    {
        $userId = Auth::id();

        // Tugas tidak boleh dibuat tanpa pemilik, jadi gagalkan secara eksplisit
        if ($userId === null) {
            throw new AuthenticationException('Unauthenticated.');
        }

        // Menggabungkan 'user_id' dari user yang sedang login dengan array data tugas
        $data = ['user_id' => $userId] + $data;

        // Menyimpan data tugas baru ke tabel 'tasks'
        return Task::create($data);
    }

    // Fungsi untuk memproses pembaruan/update data tugas yang sudah ada
    public function updateTask(int $id, array $data): Task
    {
        // 1. Mencari data task berdasarkan ID
        $task = $this->getTaskById($id);

        // 2. Memperbarui kolom task sesuai array data baru, gagalkan jika penyimpanan tidak berhasil
        if ($task->update($data) === false) {
            throw new RuntimeException("Failed to update task [{$id}].");
        }

        // 3. Mengembalikan objek task yang sudah diperbarui
        return $task;
    }

    // Fungsi untuk memproses penghapusan data tugas
    public function deleteTask(int $id): void
    {
        // 1. Mencari data task berdasarkan ID
        $task = $this->getTaskById($id);

        // 2. Menghapus data task tersebut dari database, gagalkan jika penghapusan tidak berhasil
        if ($task->delete() === false) {
            throw new RuntimeException("Failed to delete task [{$id}].");
        }
    }
}
