<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegisterRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_authorizes_every_request(): void
    {
        $this->assertTrue((new RegisterRequest)->authorize());
    }

    public function test_it_accepts_a_valid_payload(): void
    {
        $this->assertTrue($this->validate([
            'name' => 'Aziel',
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->passes());
    }

    public function test_it_rejects_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'aziel@example.com']);

        $validator = $this->validate([
            'name' => 'Aziel',
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $expectedErrorKeys
     */
    #[DataProvider('invalidPayloads')]
    public function test_it_rejects_invalid_payloads(array $payload, array $expectedErrorKeys): void
    {
        $validator = $this->validate($payload);

        $this->assertTrue($validator->fails());
        $this->assertSame($expectedErrorKeys, array_keys($validator->errors()->toArray()));
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidPayloads(): array
    {
        $valid = [
            'name' => 'Aziel',
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ];

        return [
            'missing name' => [array_diff_key($valid, ['name' => null]), ['name']],
            'malformed email' => [['email' => 'not-an-email'] + $valid, ['email']],
            'short password' => [['password' => 'short', 'password_confirmation' => 'short'] + $valid, ['password', 'password_confirmation']],
            'unconfirmed password' => [['password_confirmation' => 'other-password'] + $valid, ['password']],
            'missing confirmation' => [array_diff_key($valid, ['password_confirmation' => null]), ['password', 'password_confirmation']],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function validate(array $payload): \Illuminate\Validation\Validator
    {
        return Validator::make($payload, (new RegisterRequest)->rules());
    }
}
