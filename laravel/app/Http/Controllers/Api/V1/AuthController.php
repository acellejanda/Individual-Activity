<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

/**
 * @group Authentication
 */
class AuthController extends Controller
{
    use ApiResponses;

    /**
     * Register
     *
     * Create an account and receive a Bearer token.
     *
     * @unauthenticated
     */
    public function register(RegisterUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        /** @var JWTGuard $guard */
        $guard = Auth::guard('api');

        $token = $guard->login($user);

        return $this->ok(
            'Registered successfully',
            $this->formatToken($token)
        );
    }

    /**
     * Log in
     *
     * Exchange your email and password for a Bearer token.
     *
     * @unauthenticated
     */
    public function login(LoginUserRequest $request)
    {
        $credentials = $request->only('email', 'password');

        /** @var JWTGuard $guard */
        $guard = Auth::guard('api');

        if (!$token = $guard->attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }

        return $this->ok(
            'Login successful',
            $this->formatToken($token)
        );
    }

    // Get authenticated user
    public function me()
    {
        return $this->ok(
            'User retrieved',
            Auth::guard('api')->user()
        );
    }

    // Format JWT token
    protected function formatToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl', 60) * 60,
        ];
    }

    // Refresh JWT token
    public function refresh()
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard('api');

        return $this->ok(
            'Token refreshed',
            $this->formatToken($guard->refresh())
        );
    }

    // Logout user
    public function logout()
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard('api');

        $guard->logout();

        return $this->ok(
            'Successfully logged out',
            null
        );
    }
}