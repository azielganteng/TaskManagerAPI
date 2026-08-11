<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\AuthController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Service\AuthService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mockery;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    private AuthService&MockInterface $service;

    private AuthController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->service = Mockery::mock(AuthService::class);
        $this->controller = new AuthController($this->service);
    }

    public function test_register_returns_the_created_user(): void
    {
        $payload = ['name' => 'Aziel', 'email' => 'aziel@example.com', 'password' => 'secret-password'];
        $user = new User(['name' => 'Aziel', 'email' => 'aziel@example.com']);
        $this->service->shouldReceive('registerUser')->once()->with($payload)->andReturn($user);

        $response = $this->controller->register($this->registerRequest($payload));

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('User registered successfully', $response->getData(true)['message']);
        $this->assertSame('aziel@example.com', $response->getData(true)['user']['email']);
        $this->assertArrayNotHasKey('password', $response->getData(true)['user']);
    }

    public function test_register_returns_the_failure_message_when_the_service_throws(): void
    {
        $this->service->shouldReceive('registerUser')->once()->andThrow(new RuntimeException('email already taken'));

        $response = $this->controller->register($this->registerRequest([]));

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['message' => 'email already taken'], $response->getData(true));
    }

    public function test_login_returns_the_user_and_token(): void
    {
        $credentials = ['email' => 'aziel@example.com', 'password' => 'secret-password'];
        $this->service->shouldReceive('loginUser')->once()->with($credentials)->andReturn([
            'user' => new User(['name' => 'Aziel', 'email' => 'aziel@example.com']),
            'token' => 'plain-text-token',
        ]);

        $response = $this->controller->login($this->loginRequest($credentials));

        $this->assertSame(200, $response->getStatusCode());
        $data = $response->getData(true);
        $this->assertTrue($data['success']);
        $this->assertSame('User logged in successfully', $data['message']);
        $this->assertSame('aziel@example.com', $data['data']['email']);
        $this->assertSame('plain-text-token', $data['token']);
    }

    public function test_login_uses_the_exception_code_as_the_status_code(): void
    {
        $this->service->shouldReceive('loginUser')->once()->andThrow(new Exception('Invalid login details', 401));

        $response = $this->controller->login($this->loginRequest([]));

        $this->assertSame(401, $response->getStatusCode());
        $this->assertSame(['message' => 'Invalid login details'], $response->getData(true));
    }

    public function test_login_returns_a_generic_error_for_non_exception_throwables(): void
    {
        $this->service->shouldReceive('loginUser')->once()->andThrow(new \TypeError('unexpected type'));

        $response = $this->controller->login($this->loginRequest([]));

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['message' => 'internal server error'], $response->getData(true));
    }

    public function test_logout_deletes_the_current_token(): void
    {
        $user = new User(['name' => 'Aziel']);
        $request = Request::create('/api/logout', 'POST');
        $request->setUserResolver(fn () => $user);
        $this->service->shouldReceive('logoutUser')->once()->with($user);

        $response = $this->controller->logout($request);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(['success' => true, 'message' => 'User logged out successfully'], $response->getData(true));
    }

    public function test_logout_returns_a_generic_error_when_the_service_throws(): void
    {
        $request = Request::create('/api/logout', 'POST');
        $request->setUserResolver(fn () => new User);
        $this->service->shouldReceive('logoutUser')->once()->andThrow(new RuntimeException('boom'));

        $response = $this->controller->logout($request);

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['message' => 'internal server error'], $response->getData(true));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function registerRequest(array $payload): RegisterRequest
    {
        $request = Mockery::mock(RegisterRequest::class);
        $request->shouldReceive('validated')->andReturn($payload);

        return $request;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function loginRequest(array $payload): LoginRequest
    {
        $request = Mockery::mock(LoginRequest::class);
        $request->shouldReceive('validated')->andReturn($payload);

        return $request;
    }
}
