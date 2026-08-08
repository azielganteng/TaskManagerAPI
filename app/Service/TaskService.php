<?php

namespace App\Service;

use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\Auth;

// Class Service untuk mengelola logika bisnis terkait data Task (Tugas)
class TaskService
{
    /**
     * @var TaskRepositoryInterface
     */
    // Property private untuk menyimpan instance dari TaskRepositoryInterface
    private $taskRepository;

    // Constructor untuk menerapkan Dependency Injection pada TaskRepositoryInterface
    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }
    
    // Fungsi untuk mengambil seluruh daftar tugas milik user yang sedang login
    public function getAllTasks()
    {
        // Mengambil ID user yang sedang diautentikasi/login
        $user_id = Auth::id();

        // Meneruskan ID user ke repository untuk mengambil seluruh tugas miliknya
        return $this->taskRepository->getAllTasks($user_id);
    }

    // Fungsi untuk mengambil detail satu tugas berdasarkan ID
    public function getTaskById(int $id)
    {
        // Memanggil repository untuk mencari data tugas berdasarkan ID
        return $this->taskRepository->getTaskById($id);
    }

    // Fungsi untuk memproses pembuatan tugas baru
    public function createTask(array $data)
    {
        // Meneruskan data tugas ke repository untuk disimpan ke database
        return $this->taskRepository->createTask($data);
    }

    // Fungsi untuk memproses pembaharuan/update data tugas
    public function updateTask(int $id, array $data)
    {
        // Meneruskan ID dan data perubahan ke repository untuk di-update
        return $this->taskRepository->updateTask($id, $data);
    }

    // Fungsi untuk memproses penghapusan tugas
    public function deleteTask(int $id)
    {
        // Meneruskan ID tugas ke repository untuk dihapus
        return $this->taskRepository->deleteTask($id);
    }
}