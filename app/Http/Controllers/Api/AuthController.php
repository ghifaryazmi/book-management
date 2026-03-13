<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use OpenApi\Annotations as OA; 
class AuthController extends BaseController
{
    /**
     * @OA\Post(path="/api/auth/register", tags={"Auth"}, summary="Register a new user", @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"name","email","password","password_confirmation"},
     *     @OA\Property(property="name", type="string", example="John Doe"),
     *     @OA\Property(property="email", type  ="string", example="john@example.com"),
     *     @OA\Property(property="password", type="string", example="secret123"),
     *     @OA\Property(property="password_confirmation", type="string", example="secret123")
     *   )),
     *   @OA\Response(response=201, description="User registered successfully"),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->validated());
        $token = Auth::guard('api')->login($user);
        return $this->success($this->tokenData($token), 'User registered successfully', 201);
    }

    /**
     * @OA\Post(
     *   path="/api/auth/login",
     *   tags={"Auth"},
     *   summary="Login and get JWT token",
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"email","password"},
     *     @OA\Property(property="email", type="string", example="john@example.com"),
     *     @OA\Property(property="password", type="string", example="secret123")
     *   )),
     *   @OA\Response(response=200, description="Login successful"),
     *   @OA\Response(response=401, description="Invalid credentials")
     * )
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }
        return $this->success($this->tokenData($token), 'Login successful');
    }

    /**
     * @OA\Post(
     *   path="/api/auth/logout",
     *   tags={"Auth"},
     *   summary="Logout current user",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="Logged out"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function logout(): JsonResponse
    {
        Auth::guard('api')->logout();
        return $this->success(null, 'Logged out successfully');
    }

    /**
     * @OA\Get(
     *   path="/api/auth/me",
     *   tags={"Auth"},
     *   summary="Get authenticated user info",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="User info"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function me(): JsonResponse
    {
        return $this->success(Auth::guard('api')->user());
    }

    private function tokenData(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ];
    }
}