<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginRequestTest extends TestCase
{
    public function test_it_authorizes_every_request(): void
    {
        $this->assertTrue((new LoginRequest)->authorize());
    }

    public function test_it_accepts_a_valid_payload(): void
    {
        $validator = Validator::make(
            ['email' => 'aziel@example.com', 'password' => 'secret-password'],
            (new LoginRequest)->rules()
        );

        $this->assertTrue($validator->passes());
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $expectedErrorKeys
     */
    #[DataProvider('invalidPayloads')]
    public function test_it_rejects_invalid_payloads(array $payload, array $expectedErrorKeys): void
    {
        $validator = Validator::make($payload, (new LoginRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertSame($expectedErrorKeys, array_keys($validator->errors()->toArray()));
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidPayloads(): array
    {
        return [
            'empty payload' => [[], ['email', 'password']],
            'malformed email' => [['email' => 'not-an-email', 'password' => 'secret-password'], ['email']],
            'short password' => [['email' => 'aziel@example.com', 'password' => 'short'], ['password']],
        ];
    }
}
