<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    public function getAllTasks(int $userId): Collection;

    public function getTaskById(int $id): Task;

    public function createTask(array $data): Task;

    public function updateTask(int $id, array $data): Task;

    public function deleteTask(int $id): void;
}
