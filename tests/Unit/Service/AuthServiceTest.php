<?php

namespace Tests\Unit\Service;

use App\Models\User;
use App\Service\AuthService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new AuthService;
    }

    public function test_register_user_persists_user_and_hashes_password(): void
    {
        $user = $this->service->registerUser([
            'name' => 'Aziel',
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'aziel@example.com', 'name' => 'Aziel']);
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    public function test_login_user_returns_user_and_token_for_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
        ]);

        $data = $this->service->loginUser([
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
        ]);

        $this->assertTrue($user->is($data['user']));
        $this->assertNotEmpty($data['token']);
        $this->assertNotNull(PersonalAccessToken::findToken($data['token']));
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'auth_token',
        ]);
    }

    public function test_login_user_throws_unauthorized_exception_for_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'aziel@example.com',
            'password' => 'secret-password',
        ]);

        try {
            $this->service->loginUser([
                'email' => 'aziel@example.com',
                'password' => 'wrong-password',
            ]);
            $this->fail('Expected an exception for invalid credentials.');
        } catch (Exception $e) {
            $this->assertSame('Invalid login details', $e->getMessage());
            $this->assertSame(401, $e->getCode());
        }

        $this->assertGuest();
    }

    public function test_logout_user_deletes_the_current_access_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token');
        $user->withAccessToken($token->accessToken);

        $this->service->logoutUser($user);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_logout_user_without_current_token_does_nothing(): void
    {
        $user = User::factory()->create();
        $user->createToken('auth_token');

        $this->service->logoutUser($user);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }
}
