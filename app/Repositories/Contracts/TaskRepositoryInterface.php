<?php
namespace App\Repositories\Contracts;

interface TaskRepositoryInterface
{
    public function getAllTasks(int $userId);
    public function getTaskById(int $id);
    public function createTask(array $data);
    public function updateTask(int $id, array $data);
    public function deleteTask(int $id);
}