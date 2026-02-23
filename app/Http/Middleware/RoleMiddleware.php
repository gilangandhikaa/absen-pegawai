<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // ========================================
        // 1. CHECK AUTHENTICATION
        // ========================================
        if (!Auth::check()) {
            return $this->handleUnauthenticated($request);
        }

        $user = Auth::user();

        // ========================================
        // 2. CHECK ROLE PERMISSION
        // ========================================
        $hasValidRole = false;
        foreach ($roles as $role) {
            if ($user->role === $role) {
                $hasValidRole = true;
                break;
            }
        }

        // ========================================
        // 3. HANDLE UNAUTHORIZED ACCESS
        // ========================================
        if (!$hasValidRole) {
            $this->logUnauthorizedAccess($request, $user, $roles);
            return $this->handleUnauthorized($request, $user, $roles);
        }

        return $next($request);
    }

    /**
     * Handle unauthenticated request.
     */
    protected function handleUnauthenticated(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'status_code' => 401,
            ], 401);
        }

        return redirect()->route('login')
            ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan.');
    }

    /**
     * Handle unauthorized access.
     */
    protected function handleUnauthorized(Request $request, $user, array $roles): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
                'status_code' => 403,
                'data' => [
                    'your_role' => $user->role,
                    'required_roles' => $roles,
                ],
            ], 403);
        }

        // Log the attempt
        Log::warning('Unauthorized access attempt', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'required_roles' => $roles,
            'ip_address' => $request->ip(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
        ]);

        // Redirect based on user's role
        return $this->redirectBasedOnRole($user, $request);
    }

    /**
     * Log unauthorized access attempt.
     */
    protected function logUnauthorizedAccess(Request $request, $user, array $roles): void
    {
        Log::channel('security')->warning('Unauthorized Access Attempt', [
            'timestamp' => now()->toIso8601String(),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'access' => [
                'required_roles' => $roles,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
            ],
        ]);
    }

    /**
     * Redirect user based on their role.
     */
    protected function redirectBasedOnRole($user, Request $request): Response
    {
        $redirectRoute = match ($user->role) {
            'admin' => 'admin.pegawai.index',
            'pegawai' => 'pegawai.absensi.index',
            default => 'dashboard',
        };

        $roleName = match ($user->role) {
            'admin' => 'Administrator',
            'pegawai' => 'Pegawai',
            default => 'User',
        };

        return redirect()->route($redirectRoute)
            ->with('error', "Akses ditolak. Anda login sebagai {$roleName} dan tidak memiliki izin untuk halaman ini.");
    }
}