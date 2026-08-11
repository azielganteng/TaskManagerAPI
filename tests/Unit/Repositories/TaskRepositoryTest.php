<?php

namespace Tests\Unit\Repositories;

use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private TaskRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = new TaskRepository;
    }

    public function test_get_all_tasks_only_returns_tasks_owned_by_the_given_user(): void
    {
        $user = User::factory()->create();
        $owned = Task::factory()->count(2)->create(['user_id' => $user->id]);
        Task::factory()->create();

        $tasks = $this->repository->getAllTasks($user->id);

        $this->assertCount(2, $tasks);
        $this->assertEqualsCanonicalizing($owned->pluck('id')->all(), $tasks->pluck('id')->all());
    }

    public function test_get_all_tasks_returns_empty_collection_when_user_has_no_tasks(): void
    {
        Task::factory()->create();

        $this->assertCount(0, $this->repository->getAllTasks(User::factory()->create()->id));
    }

    public function test_get_task_by_id_returns_the_matching_task(): void
    {
        $task = Task::factory()->create();

        $this->assertTrue($task->is($this->repository->getTaskById($task->id)));
    }

    public function test_get_task_by_id_throws_when_task_does_not_exist(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->repository->getTaskById(404);
    }

    public function test_create_task_assigns_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $task = $this->repository->createTask([
            'title' => 'Write tests',
            'description' => 'For the repository',
            'status' => 'pending',
            'priority' => 'high',
            'deadline' => '2026-12-31',
        ]);

        $this->assertSame($user->id, $task->user_id);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Write tests', 'user_id' => $user->id]);
    }

    public function test_create_task_ignores_a_user_id_supplied_in_the_payload(): void
    {
        $other = User::factory()->create();
        $authenticated = User::factory()->create();
        $this->actingAs($authenticated);

        $task = $this->repository->createTask([
            'title' => 'Spoofed owner',
            'description' => 'The authenticated user always wins',
            'status' => 'pending',
            'priority' => 'low',
            'user_id' => $other->id,
        ]);

        $this->assertSame($authenticated->id, $task->user_id);
    }

    public function test_update_task_persists_the_given_attributes(): void
    {
        $task = Task::factory()->create(['status' => 'pending', 'title' => 'Old title']);

        $updated = $this->repository->updateTask($task->id, ['status' => 'completed', 'title' => 'New title']);

        $this->assertSame('completed', $updated->status);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'completed', 'title' => 'New title']);
    }

    public function test_update_task_throws_when_task_does_not_exist(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->repository->updateTask(404, ['status' => 'completed']);
    }

    public function test_delete_task_removes_the_task(): void
    {
        $task = Task::factory()->create();

        $this->assertTrue((bool) $this->repository->deleteTask($task->id));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_delete_task_throws_when_task_does_not_exist(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->repository->deleteTask(404);
    }
}
