<?php

namespace App\Http\Controllers;
use App\Service\TaskService;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
   // Property untuk menyimpan instance dari TaskService
private TaskService $taskService;

// Constructor untuk menyisipkan (Dependency Injection) TaskService ke dalam Controller
public function __construct(TaskService $taskService)
{
    $this->taskService = $taskService;
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->tryOrFail(function () {
            $task = $this->taskService->getAllTasks(); // Mengambil semua data tugas dari Service

            return $this->successResponse('Task retrieved successfully', TaskResource::collection($task));
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        return $this->tryOrFail(function () use ($request) {
            $task = $this->taskService->createTask($request->validated());

            return $this->successResponse('Task created successfully', new TaskResource($task), 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->tryOrFail(function () use ($id) {
            $task = $this->taskService->getTaskById($id);

            return $this->successResponse('Task retrieved successfully', new TaskResource($task));
        });
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        return $this->tryOrFail(function () use ($request, $id) {
            // Memperbarui data tugas berdasarkan ID menggunakan data yang sudah tervalidasi
            $updateTask = $this->taskService->updateTask($id, $request->validated());

            return $this->successResponse('Task updated successfully', new TaskResource($updateTask));
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->tryOrFail(function () use ($id) {
            $this->taskService->deleteTask($id);

            return $this->successResponse('Task deleted successfully');
        });
    }
}
