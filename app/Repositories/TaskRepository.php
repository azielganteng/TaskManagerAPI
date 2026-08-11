<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\Auth;

// Class Implementasi dari TaskRepositoryInterface (Repository Pattern)
// Bertugas menangani kueri database (Eloquent) secara langsung ke tabel 'tasks'
class TaskRepository implements TaskRepositoryInterface
{
    // Fungsi untuk mengambil semua daftar tugas milik user tertentu berdasarkan ID User
    public function getAllTasks(int $userId)
    {
        // Mengambil semua data task yang memiliki 'user_id' sesuai parameter
        return Task::query()->where('user_id', $userId)->get();
    }

    // Fungsi untuk mengambil satu detail tugas berdasarkan ID
    public function getTaskById(int $id)
    {
        // Mencari data task milik user yang sedang login (otomatis melempar error 404 jika tidak ditemukan)
        return Task::query()->where('user_id', Auth::id())->findOrFail($id);
    }

    // Fungsi untuk memproses pembuatan dan penyimpanan data tugas baru
    public function createTask(array $data)
    {
        // Menggabungkan 'user_id' dari user yang sedang login dengan array data tugas
        $data=['user_id'=> Auth::id()] +$data;

        // Menyimpan data tugas baru ke tabel 'tasks'
        return Task::create($data);
    }

    // Fungsi untuk memproses pembaruan/update data tugas yang sudah ada
    public function updateTask(int $id, array $data)
    {
        // 1. Mencari data task berdasarkan ID
        $task = $this->getTaskById($id);

        // 2. Memperbarui kolom task sesuai array data baru
        $task->update($data);

        // 3. Mengembalikan objek task yang sudah diperbarui
        return $task;
    }

    // Fungsi untuk memproses penghapusan data tugas
    public function deleteTask(int $id)
    {
        // 1. Mencari data task berdasarkan ID
        $task = $this->getTaskById($id);

        // 2. Menghapus data task tersebut dari database
        return $task->delete();
    }
}