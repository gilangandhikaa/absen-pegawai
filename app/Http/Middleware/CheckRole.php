<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                    'status' => 'error'
                ], 401);
            }
            
            return redirect()->route('login')
                ->withErrors(['message' => 'Silakan login terlebih dahulu']);
        }

        $user = Auth::user();

        // Check if user has any of the required roles
        $hasRole = false;
        
        foreach ($roles as $role) {
            if ($user->role === $role) {
                $hasRole = true;
                break;
            }
        }

        // If user doesn't have the required role
        if (!$hasRole) {
            // Log unauthorized access attempt
            Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'ip_address' => $request->ip(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized access. Anda tidak memiliki izin untuk mengakses halaman ini.',
                    'status' => 'error',
                    'required_roles' => $roles,
                    'user_role' => $user->role
                ], 403);
            }

            // Redirect based on user's role
            if ($user->role === 'pegawai') {
                return redirect()->route('pegawai.absensi.index')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } elseif ($user->role === 'admin') {
                return redirect()->route('admin.pegawai.index')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } else {
                return redirect()->route('dashboard')
                    ->with('error', 'Akses ditolak. Silakan hubungi administrator.');
            }
        }

        return $next($request);
    }
}