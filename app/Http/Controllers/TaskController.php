<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Service\TaskService;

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
        $task = $this->taskService->getAllTasks(); // Mengambil semua data tugas dari Service

        return response()->json([
            'success' => true,
            'message' => 'Task retrieved successfully',
            'data' => TaskResource::collection($task),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => new TaskResource($task),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = $this->taskService->getTaskById((int) $id);

        return response()->json([
            'success' => true,
            'message' => 'Task retrieved successfully',
            'data' => new TaskResource($task),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        // Memperbarui data tugas berdasarkan ID menggunakan data yang sudah tervalidasi
        $updateTask = $this->taskService->updateTask((int) $id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => new TaskResource($updateTask),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->taskService->deleteTask((int) $id);

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully',
        ], 200);
    }
}
