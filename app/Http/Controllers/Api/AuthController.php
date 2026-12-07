<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

use App\Models\User;
use App\Models\RefreshToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'status' => 401,
                    'error' => 'Invalid email or password'
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'status' => 500,
                'error' => 'Could not create token'
            ], 500);
        }

        $user = JWTAuth::user();
        
        $tokenexpire = auth('api')->factory()->getTTL() / 60 .' '.'Hour';

        $refreshToken = Str::random(64);
        RefreshToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $refreshToken),
            'expires_at' => Carbon::now()->addDays(30),
        ]);

        return response()->json([
            'status' => 200,
            'data' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
            'refresh_token' => $refreshToken,
            'role' => $user->role->name,
            'expires_in' => $tokenexpire
        ]);
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        try {
            $token = JWTAuth::fromUser($user);
        } catch (JWTException $e) {
            return response()->json([
                'status' => 500,
                'error'  => 'Could not create token'
            ], 500);
        }
        $user->makeHidden(['role']);
        $tokenexpire = auth('api')->factory()->getTTL() / 60 .' '.'Hour';

        return response()->json([
            'status' => 200,
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => $user->role->name,
            'expires_in' => $tokenexpire
        ], 200);
    }

    public function getUser()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'status' => 404,
                    'error'  => 'User not found'
                ], 404);
            }
            $user->makeHidden(['role']);

            return response()->json([
                'status' => 200,
                'user' => $user,
                'role' => $user->role->name
            ], 200);
        } catch (JWTException $e) {
            return response()->json([
                'status' => 500,
                'error' => 'Failed to fetch user profile'
            ], 500);
        }
    }

    public function refresh(Request $request)
    {
        $request->validate([
            'refresh_token' => 'required|string',
        ]);

        $hashedToken = hash('sha256', $request->refresh_token);

        $refreshToken = RefreshToken::where('token', $hashedToken)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$refreshToken) {
            return response()->json([
                'status' => 401,
                'error'  => 'Invalid refresh token'
            ], 401);
        }

        $user = $refreshToken->user;

        $newToken = JWTAuth::fromUser($user);

        return response()->json([
            'status' => 200,
            'data' => $user,
            'access_token' => $newToken,
            'expires_in' => auth('api')->factory()->getTTL() / 60 .' '. 'Hour'
        ]);
    }

    public function refreshToken()
    {
        try {
            
            $user = auth('api')->user();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            $newToken = auth('api')->refresh();
            
            return response()->json([
                'status'       => 200,
                'data'         => $user,
                'access_token' => $newToken,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() / 60 .' '. 'Hour'
            ], 200);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'status' => 401,
                'error'  => 'Token cannot be refreshed'
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            // Delete all refresh tokens for user
            RefreshToken::where('user_id', Auth::id())->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Successfully logged out!'
            ]);
        } catch (JWTException $e) {
            return response()->json([
                'status' => 500,
                'error' => 'Failed to logout, token invalid'
            ], 500);
        }
    }

    public function updateUser(Request $request)
    {
        try {
            $user = Auth::user();
            $user->update($request->only(['name', 'email']));
            return response()->json([
                'status' => 200,
                'data'   => $user
            ], 200);
        } catch (JWTException $e) {
            return response()->json([
                'status' => 500,
                'error' => 'Failed to update user'
            ], 500);
        }
    }

}
