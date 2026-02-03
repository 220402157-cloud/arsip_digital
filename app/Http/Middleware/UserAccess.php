<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException; // For better exception handling

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $userType): Response
    {
        
        // 1. Check if the user is authenticated
        
       if (!Auth::check()) {
        return response()->json(['message' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
    }



    $user = Auth::user();

    // Ambil role hasil accessor
    $currentRole = $user->type; // contoh: 'admin', 'waka', 'kepala'

    // Jika role tidak sesuai dengan middleware parameter, redirect ke yang benar
    if ($currentRole !== $userType) {
        $prefix = $currentRole; // route prefix folder: /admin, /waka, /kepala
        $path = $request->path(); // misal: 'kepala/surat_keluar'
        
        // Hapus prefix lama di URL agar bisa diganti
        $pathParts = explode('/', $path);
        if (count($pathParts) > 1 && in_array($pathParts[0], ['waka', 'admin', 'kepala'])) {
            array_shift($pathParts); // hapus 'kepala' lama
        }

        $newPath = $prefix . '/' . implode('/', $pathParts); // bangun path baru

        return redirect($newPath);
    }

    return $next($request);


    return response()->json(['message' => 'You do not have permission to access this page.'], Response::HTTP_FORBIDDEN);

        
        // Optional: Throw an AccessDeniedHttpException for more robust exception handling
        // throw new AccessDeniedHttpException('You do not have permission to access this page.');
        
    }

}