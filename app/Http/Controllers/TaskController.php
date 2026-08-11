<?php

namespace App\Http\Controllers;
use App\Service\TaskService;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use Throwable;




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
        try{
            $task = $this->taskService->getAllTasks(); // Mengambil semua data tugas dari Service
            return response()->json([
                'success' => true,
                'message' => 'Task retrieved successfully',
                'data' => TaskResource::collection($task),
            ],200);
        }catch(Throwable $e){
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'internal server error'
            ],500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        try{
            $task = $this->taskService->createTask($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'data' => new TaskResource($task),
            ],201);
        }catch(Throwable $e){
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'internal server error'
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $task = $this->taskService->getTaskById($id);
            return response()->json([
                'success' => true,
                'message' => 'Task retrieved successfully',
                'data' => new TaskResource($task),
            ],200);
        }catch(Throwable $e){
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'internal server error'
            ],500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        try{
            // Memperbarui data tugas berdasarkan ID menggunakan data yang sudah tervalidasi
            $updateTask = $this->taskService->updateTask($id,$request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'data' => new TaskResource($updateTask),
            ],200);
        }catch(Throwable $e){
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'internal server error'
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $this->taskService->deleteTask($id);
            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ],200);
        }catch(Throwable $e){
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'internal server error'
            ],500);
        }
    }
   
    
}
