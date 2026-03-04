<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Support\ApiResponder;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class AuthController extends Controller
{
    use ApiResponder;

    public function register(RegisterRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->string('name')->toString(),
                'userid' => 'CUST' . random_int(100000, 999999),
                'email' => $request->string('email')->toString(),
                'phone' => $request->input('phone'),
                'customer_type' => 'regular',
                'is_active' => true,
                'can_access_admin_panel' => false,
                'password' => Hash::make($request->string('password')->toString()),
            ]);

            $token = $user->createToken($request->input('device_name', 'mobile-' . Str::random(6)))->plainTextToken;

            return $this->success([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => new UserResource($user),
            ], 'Registered successfully', 201);
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Registration failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $user = User::where('email', $request->string('email')->toString())->first();

            if (!$user || !Hash::check($request->string('password')->toString(), $user->password)) {
                return $this->error('Invalid credentials', 401);
            }

            if (!$user->is_active) {
                return $this->error('User account is inactive', 403);
            }

            $token = $user->createToken($request->input('device_name', 'mobile-' . Str::random(6)))->plainTextToken;

            return $this->success([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => new UserResource($user),
            ], 'Logged in successfully');
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Login failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function me()
    {
        return $this->success(new UserResource(request()->user()), 'Profile fetched');
    }

    public function logout()
    {
        try {
            request()->user()?->currentAccessToken()?->delete();
            return $this->success(null, 'Logged out successfully');
        } catch (Throwable $e) {
            return $this->error('Logout failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function logoutAll()
    {
        try {
            request()->user()?->tokens()->delete();
            return $this->success(null, 'Logged out from all devices');
        } catch (Throwable $e) {
            return $this->error('Logout all failed', 500, ['message' => $e->getMessage()]);
        }
    }
}
