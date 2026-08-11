<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpdateTaskRequestTest extends TestCase
{
    public function test_it_authorizes_every_request(): void
    {
        $this->assertTrue((new UpdateTaskRequest)->authorize());
    }

    public function test_it_accepts_an_empty_payload_because_every_field_is_optional(): void
    {
        $this->assertTrue(Validator::make([], (new UpdateTaskRequest)->rules())->passes());
    }

    public function test_it_accepts_a_partial_payload(): void
    {
        $this->assertTrue(Validator::make(['status' => 'completed'], (new UpdateTaskRequest)->rules())->passes());
    }

    public function test_it_accepts_a_null_deadline(): void
    {
        $this->assertTrue(Validator::make(['deadline' => null], (new UpdateTaskRequest)->rules())->passes());
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $expectedErrorKeys
     */
    #[DataProvider('invalidPayloads')]
    public function test_it_rejects_invalid_payloads(array $payload, array $expectedErrorKeys): void
    {
        $validator = Validator::make($payload, (new UpdateTaskRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertSame($expectedErrorKeys, array_keys($validator->errors()->toArray()));
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidPayloads(): array
    {
        return [
            'present but empty title' => [['title' => ''], ['title']],
            'present but empty description' => [['description' => ''], ['description']],
            'unknown status' => [['status' => 'archived'], ['status']],
            'unknown priority' => [['priority' => 'urgent'], ['priority']],
            'invalid deadline' => [['deadline' => 'tomorrow-ish'], ['deadline']],
            'title too long' => [['title' => str_repeat('a', 256)], ['title']],
        ];
    }
}
