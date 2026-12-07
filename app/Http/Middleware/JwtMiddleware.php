<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Exception;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json([
                    'status' => 404,
                    'error'  => 'User not found!'
                ], 404);
            }
            
        } catch (TokenExpiredException $e) {
            return response()->json([
                'status' => 401,
                'error'  => 'Token has expired!'
            ], 401);

        } catch (TokenInvalidException $e) {
            return response()->json([
                'status' => 401,
                'error'  => 'Token is invalid!'
            ], 401);

        } catch (JWTException $e) {
            return response()->json([
                'status' => 401,
                'error'  => 'Token is absent!'
            ], 401);
        } catch (Exception $e) {
            return response()->json([
                'status' => 401,
                'error'  => 'Authorization error: ' . $e->getMessage()
            ], 401);
        }

        // Role check (only if roles passed)
        if (!empty($roles)) {
            if (!$user || !$user->role || !in_array($user->role->name, $roles)) {
                return response()->json([
                    'status' => 403,
                    'error'  => 'Access Denied! You do not have the required role.'
                ], 403);
            }
        }

        return $next($request);
    }
}
