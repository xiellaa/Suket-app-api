<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini diimpor
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // PERHATIAN: Pastikan user terautentikasi (Auth::check()) DAN memiliki role 'admin'.
        // Jika tidak, kembalikan response Unauthorized (403 Forbidden).
        if (Auth::check() && $request->user()->role === 'admin') {
            return $next($request);
        }

        // Jika user tidak terautentikasi atau bukan admin
        // Anda bisa memilih 401 Unauthorized (jika tidak ada token sama sekali)
        // atau 403 Forbidden (jika ada token tapi tidak memiliki hak akses)
        return response()->json(['message' => 'Akses ditolak. Anda tidak memiliki izin admin.'], 403);
    }
}