<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\TaskController;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Service\TaskService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Mockery;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    private TaskService&MockInterface $service;

    private TaskController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->service = Mockery::mock(TaskService::class);
        $this->controller = new TaskController($this->service);
    }

    public function test_index_returns_the_task_collection(): void
    {
        $this->service->shouldReceive('getAllTasks')->once()->andReturn(collect([$this->task(1, 'First')]));

        $response = $this->controller->index();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame([
            'success' => true,
            'message' => 'Task retrieved successfully',
            'data' => [['id' => 1, 'title' => 'First', 'description' => 'd', 'status' => 'pending', 'user_id' => 2]],
        ], $response->getData(true));
    }

    public function test_index_returns_a_generic_error_when_the_service_fails(): void
    {
        $this->service->shouldReceive('getAllTasks')->once()->andThrow(new RuntimeException('boom'));

        $response = $this->controller->index();

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['success' => false, 'message' => 'internal server error'], $response->getData(true));
    }

    public function test_store_creates_a_task(): void
    {
        $payload = ['title' => 'First', 'description' => 'd', 'status' => 'pending', 'priority' => 'low'];
        $this->service->shouldReceive('createTask')->once()->with($payload)->andReturn($this->task(1, 'First'));

        $response = $this->controller->store($this->storeRequest($payload));

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('Task created successfully', $response->getData(true)['message']);
        $this->assertSame(1, $response->getData(true)['data']['id']);
    }

    public function test_store_surfaces_the_exception_message_when_creation_fails(): void
    {
        $this->service->shouldReceive('createTask')->once()->andThrow(new RuntimeException('title is taken'));

        $response = $this->controller->store($this->storeRequest(['title' => 'First']));

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['success' => false, 'message' => 'title is taken'], $response->getData(true));
    }

    public function test_show_returns_the_requested_task(): void
    {
        $this->service->shouldReceive('getTaskById')->once()->with('1')->andReturn($this->task(1, 'First'));

        $response = $this->controller->show('1');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('Task retrieved successfully', $response->getData(true)['message']);
    }

    public function test_show_returns_a_generic_error_when_the_task_is_missing(): void
    {
        $this->service->shouldReceive('getTaskById')->once()->andThrow(new ModelNotFoundException);

        $response = $this->controller->show('404');

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['success' => false, 'message' => 'internal server error'], $response->getData(true));
    }

    public function test_update_returns_the_updated_task(): void
    {
        $payload = ['status' => 'completed'];
        $this->service->shouldReceive('updateTask')->once()->with('1', $payload)->andReturn($this->task(1, 'First', 'completed'));

        $response = $this->controller->update($this->updateRequest($payload), '1');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('Task updated successfully', $response->getData(true)['message']);
        $this->assertSame('completed', $response->getData(true)['data']['status']);
    }

    public function test_update_returns_a_generic_error_when_the_service_fails(): void
    {
        $this->service->shouldReceive('updateTask')->once()->andThrow(new ModelNotFoundException);

        $response = $this->controller->update($this->updateRequest([]), '404');

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['success' => false, 'message' => 'internal server error'], $response->getData(true));
    }

    public function test_destroy_deletes_the_task(): void
    {
        $this->service->shouldReceive('deleteTask')->once()->with('1')->andReturnTrue();

        $response = $this->controller->destroy('1');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(['success' => true, 'message' => 'Task deleted successfully'], $response->getData(true));
    }

    public function test_destroy_returns_a_generic_error_when_deletion_fails(): void
    {
        $this->service->shouldReceive('deleteTask')->once()->andThrow(new ModelNotFoundException);

        $response = $this->controller->destroy('404');

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['success' => false, 'message' => 'internal server error'], $response->getData(true));
    }

    private function task(int $id, string $title, string $status = 'pending'): Task
    {
        $task = new Task(['title' => $title, 'description' => 'd', 'status' => $status, 'user_id' => 2]);
        $task->id = $id;

        return $task;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function storeRequest(array $payload): StoreTaskRequest
    {
        $request = Mockery::mock(StoreTaskRequest::class);
        $request->shouldReceive('validated')->andReturn($payload);

        return $request;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function updateRequest(array $payload): UpdateTaskRequest
    {
        $request = Mockery::mock(UpdateTaskRequest::class);
        $request->shouldReceive('validated')->andReturn($payload);

        return $request;
    }
}
