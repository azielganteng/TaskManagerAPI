<?php

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\TaskMiddleware;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class TaskMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private TaskMiddleware $middleware;

    protected function setUp(): void
    {
        parent::setUp();

        $this->middleware = new TaskMiddleware;
    }

    public function test_it_allows_the_owner_of_the_task_to_continue(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->middleware->handle($this->requestForTask($task->id), fn () => new Response('next', 200));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('next', $response->getContent());
    }

    public function test_it_rejects_a_user_who_does_not_own_the_task(): void
    {
        $task = Task::factory()->create();
        $this->actingAs(User::factory()->create());

        $response = $this->middleware->handle($this->requestForTask($task->id), fn () => $this->fail('Middleware should not call next.'));

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame(['message' => 'You are not authorized to access this task'], $response->getData(true));
    }

    public function test_it_returns_not_found_when_the_task_does_not_exist(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->middleware->handle($this->requestForTask(404), fn () => $this->fail('Middleware should not call next.'));

        $this->assertSame(404, $response->getStatusCode());
        $this->assertSame(['message' => 'Task not found'], $response->getData(true));
    }

    public function test_it_rejects_a_guest_request_for_an_existing_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->middleware->handle($this->requestForTask($task->id), fn () => $this->fail('Middleware should not call next.'));

        $this->assertSame(403, $response->getStatusCode());
    }

    private function requestForTask(int|string $taskId): Request
    {
        $request = Request::create('/api/tasks/'.$taskId, 'GET');
        $route = new Route('GET', 'api/tasks/{task}', []);
        $route->bind($request);
        $route->setParameter('task', (string) $taskId);
        $request->setRouteResolver(fn () => $route);

        return $request;
    }
}
