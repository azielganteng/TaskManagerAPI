<?php

namespace Tests\Unit\Service;

use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Service\TaskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    private TaskRepositoryInterface&MockInterface $repository;

    private TaskService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = Mockery::mock(TaskRepositoryInterface::class);
        $this->service = new TaskService($this->repository);
    }

    public function test_get_all_tasks_passes_authenticated_user_id_to_repository(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->repository->shouldReceive('getAllTasks')
            ->once()
            ->with($user->id)
            ->andReturn(['task']);

        $this->assertSame(['task'], $this->service->getAllTasks());
    }

    public function test_get_task_by_id_delegates_to_repository(): void
    {
        $this->repository->shouldReceive('getTaskById')
            ->once()
            ->with(7)
            ->andReturn('found');

        $this->assertSame('found', $this->service->getTaskById(7));
    }

    public function test_create_task_delegates_to_repository(): void
    {
        $data = ['title' => 'Write tests'];

        $this->repository->shouldReceive('createTask')
            ->once()
            ->with($data)
            ->andReturn('created');

        $this->assertSame('created', $this->service->createTask($data));
    }

    public function test_update_task_delegates_to_repository(): void
    {
        $data = ['status' => 'completed'];

        $this->repository->shouldReceive('updateTask')
            ->once()
            ->with(3, $data)
            ->andReturn('updated');

        $this->assertSame('updated', $this->service->updateTask(3, $data));
    }

    public function test_delete_task_delegates_to_repository(): void
    {
        $this->repository->shouldReceive('deleteTask')
            ->once()
            ->with(9)
            ->andReturnTrue();

        $this->assertTrue($this->service->deleteTask(9));
    }
}
