<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Service\AuthService;

class AuthController extends Controller
{
   // Property private untuk menyimpan instance dari AuthService
private AuthService $authService;

// Constructor untuk menyisipkan (Dependency Injection) AuthService ke dalam Controller
public function __construct(AuthService $authService)
{
    $this->authService = $authService;
}

    public function register(RegisterRequest $request)
    {
        return $this->tryOrFail(function () use ($request) {
            $user = $this->authService->registerUser($request->validated());

            return $this->successResponse('User registered successfully', $user, 201);
        });
    }

    public function login(LoginRequest $request)
    {
        return $this->tryOrFail(function () use ($request) {
            $data = $this->authService->loginUser($request->validated());

            return $this->successResponse('User logged in successfully', $data['user'], 200, [
                'token' => $data['token'],
            ]);
        });
    }

    public function logout(Request $request)
    {
        return $this->tryOrFail(function () use ($request) {
            $this->authService->logoutUser($request->user());

            return $this->successResponse('User logged out successfully');
        });
    }
}
