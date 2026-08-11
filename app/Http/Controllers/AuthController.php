<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Service\AuthService;
use Throwable;
use Exception;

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
        try {
            $user = $this->authService->registerUser($request->validated());
            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user
            ], 201);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'internal server error'], 500);
        }
    }
    


    public function login(LoginRequest $request)
    {
        try {
            $data = $this->authService->loginUser($request->validated());
            return response()->json([
                'success'=> true,
                'message' => 'User logged in successfully',
                'data'=> $data['user'],
                'token' => $data['token']
            ], 200);
        } catch (Exception $e) {
            $status = (int) $e->getCode();

            return response()->json(
                ['message' => $e->getMessage()],
                $status >= 400 && $status < 600 ? $status : 401
            );
        }catch (Throwable $e){
            report($e);
            return response()->json(['message' => 'internal server error'], 500);
        }
    }
    public function logout(Request $request)
    {
        try{
            $this->authService->logoutUser($request->user());
            return response()->json([
                'success'=> true,
                'message' => 'User logged out successfully',
                ],200);
        }catch (Throwable $e){
            report($e);
            return response()->json(['message' => 'internal server error'], 500);

        }
    }
}
