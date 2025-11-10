<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Check if user is already logged in via session (no database needed)
        if ($request->session()->has('user')) {
            $user = $request->session()->get('user');
            $role = $user['role'] ?? 'guru';
            
            if ($role === 'admin') {
                return redirect()->route('profil');
            } else {
                $guruName = strtolower(str_replace(' ', '-', $user['name']));
                return redirect()->route('guru.name', ['name' => $guruName]);
            }
        }

        return $next($request);
    }
}
