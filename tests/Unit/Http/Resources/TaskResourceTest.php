<?php

namespace Tests\Unit\Http\Resources;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Tests\TestCase;

class TaskResourceTest extends TestCase
{
    public function test_it_exposes_only_the_public_task_fields(): void
    {
        $task = new Task([
            'title' => 'Write tests',
            'description' => 'Cover the resource',
            'status' => 'pending',
            'priority' => 'high',
            'deadline' => '2026-12-31',
            'user_id' => 3,
        ]);
        $task->id = 1;

        $payload = (new TaskResource($task))->toArray(Request::create('/api/tasks'));

        $this->assertSame([
            'id' => 1,
            'title' => 'Write tests',
            'description' => 'Cover the resource',
            'status' => 'pending',
            'user_id' => 3,
        ], $payload);
    }

    public function test_collection_maps_every_task(): void
    {
        $tasks = collect([1, 2])->map(function (int $id) {
            $task = new Task(['title' => "Task {$id}", 'description' => 'd', 'status' => 'pending', 'user_id' => 5]);
            $task->id = $id;

            return $task;
        });

        $payload = TaskResource::collection($tasks)->toArray(Request::create('/api/tasks'));

        $this->assertCount(2, $payload);
        $this->assertSame([1, 2], array_column($payload, 'id'));
        $this->assertSame(['Task 1', 'Task 2'], array_column($payload, 'title'));
    }
}
