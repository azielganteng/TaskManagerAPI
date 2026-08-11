<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use RuntimeException;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $attributes = []): User
    {
        return User::create($attributes + [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);
    }

    private function token(User $user): string
    {
        return $user->createToken('auth_token')->plainTextToken;
    }

    private function task(User $user, array $attributes = []): Task
    {
        return Task::create($attributes + [
            'user_id' => $user->id,
            'title' => 'Task title',
            'description' => 'Task description',
            'status' => 'pending',
            'priority' => 'low',
        ]);
    }

    public function test_unauthenticated_task_request_returns_json_401(): void
    {
        $this->getJson('/api/tasks')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_unknown_api_route_returns_json_404(): void
    {
        $this->getJson('/api/does-not-exist')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_login_with_wrong_password_returns_401(): void
    {
        $this->user();

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])
            ->assertStatus(401)
            ->assertJson(['success' => false, 'message' => 'Invalid login details']);
    }

    public function test_registration_validation_error_returns_422_with_errors(): void
    {
        $this->user();

        $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertStatus(422)
            ->assertJson(['success' => false])
            ->assertJsonValidationErrors('email');
    }

    public function test_missing_task_returns_404_instead_of_500(): void
    {
        $token = $this->token($this->user());

        $this->withToken($token)->getJson('/api/tasks/999')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_task_owned_by_another_user_returns_403(): void
    {
        $owner = $this->user(['email' => 'owner@example.com']);
        $task = $this->task($owner);
        $token = $this->token($this->user(['email' => 'intruder@example.com']));

        $this->withToken($token)->getJson("/api/tasks/{$task->id}")
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_invalid_task_payload_returns_422(): void
    {
        $token = $this->token($this->user());

        $this->withToken($token)->postJson('/api/tasks', ['title' => ''])
            ->assertStatus(422)
            ->assertJson(['success' => false])
            ->assertJsonValidationErrors(['title', 'description', 'status', 'priority']);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = $this->user();
        $token = $this->token($user);

        $this->withToken($token)->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertSame(0, PersonalAccessToken::query()->where('tokenable_id', $user->id)->count());
    }

    public function test_unexpected_repository_failure_is_reported_and_returns_generic_500(): void
    {
        config(['app.debug' => false]);

        $repository = $this->mock(TaskRepositoryInterface::class);
        $repository->shouldReceive('getAllTasks')->once()->andThrow(new RuntimeException('database exploded'));

        $token = $this->token($this->user());

        $response = $this->withToken($token)->getJson('/api/tasks');

        $response->assertStatus(500)
            ->assertJson(['success' => false, 'message' => 'Internal server error']);

        $this->assertStringNotContainsString('database exploded', $response->getContent());
    }

    public function test_delete_failure_propagates_instead_of_reporting_success(): void
    {
        $repository = $this->mock(TaskRepositoryInterface::class);
        $repository->shouldReceive('deleteTask')->once()->andThrow(new RuntimeException('delete failed'));

        $user = $this->user();
        $task = $this->task($user);
        $token = $this->token($user);

        $this->withToken($token)->deleteJson("/api/tasks/{$task->id}")
            ->assertStatus(500)
            ->assertJson(['success' => false]);
    }
}
