<?php

namespace Tests\Unit\Models;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_hides_sensitive_attributes_from_serialization(): void
    {
        $user = User::factory()->create();

        $serialized = $user->toArray();

        $this->assertArrayNotHasKey('password', $serialized);
        $this->assertArrayNotHasKey('remember_token', $serialized);
        $this->assertArrayHasKey('email', $serialized);
    }

    public function test_it_casts_password_and_verification_timestamp(): void
    {
        $user = User::factory()->create(['password' => 'plain-password']);

        $this->assertTrue(Hash::check('plain-password', $user->password));
        $this->assertInstanceOf(Carbon::class, $user->email_verified_at);
    }

    public function test_it_has_many_tasks(): void
    {
        $user = User::factory()->create();
        Task::factory()->count(2)->create(['user_id' => $user->id]);
        Task::factory()->create();

        $this->assertCount(2, $user->tasks);
        $this->assertTrue($user->tasks->every(fn (Task $task) => $task->user_id === $user->id));
    }

    public function test_it_can_issue_sanctum_tokens(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('auth_token');

        $this->assertNotEmpty($token->plainTextToken);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'auth_token',
        ]);
    }
}
