<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\StoreTaskRequest;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StoreTaskRequestTest extends TestCase
{
    public function test_it_authorizes_every_request(): void
    {
        $this->assertTrue((new StoreTaskRequest)->authorize());
    }

    public function test_it_accepts_a_valid_payload(): void
    {
        $validator = Validator::make(self::validPayload(), (new StoreTaskRequest)->rules());

        $this->assertTrue($validator->passes());
    }

    public function test_it_accepts_a_null_deadline(): void
    {
        $validator = Validator::make(['deadline' => null] + self::validPayload(), (new StoreTaskRequest)->rules());

        $this->assertTrue($validator->passes());
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $expectedErrorKeys
     */
    #[DataProvider('invalidPayloads')]
    public function test_it_rejects_invalid_payloads(array $payload, array $expectedErrorKeys): void
    {
        $validator = Validator::make($payload, (new StoreTaskRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertSame($expectedErrorKeys, array_keys($validator->errors()->toArray()));
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidPayloads(): array
    {
        $valid = self::validPayload();

        return [
            'empty payload' => [[], ['title', 'description', 'status', 'priority']],
            'unknown status' => [['status' => 'archived'] + $valid, ['status']],
            'unknown priority' => [['priority' => 'urgent'] + $valid, ['priority']],
            'invalid deadline' => [['deadline' => 'tomorrow-ish'] + $valid, ['deadline']],
            'title too long' => [['title' => str_repeat('a', 256)] + $valid, ['title']],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function validPayload(): array
    {
        return [
            'title' => 'Write tests',
            'description' => 'Cover the request rules',
            'status' => 'pending',
            'priority' => 'high',
            'deadline' => '2026-12-31',
        ];
    }
}
