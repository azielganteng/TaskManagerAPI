<?php

namespace Tests\Unit\Models;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_allows_mass_assignment_of_the_expected_attributes(): void
    {
        $task = new Task;

        $this->assertSame(
            ['title', 'description', 'status', 'deadline', 'priority', 'user_id'],
            $task->getFillable()
        );
    }

    public function test_it_guards_attributes_that_are_not_fillable(): void
    {
        $task = new Task(['title' => 'Write tests', 'created_at' => '2000-01-01 00:00:00']);

        $this->assertSame('Write tests', $task->title);
        $this->assertNull($task->created_at);
    }

    public function test_it_belongs_to_a_user(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($user->is($task->user));
        $this->assertSame('user_id', $task->user()->getForeignKeyName());
    }
}
