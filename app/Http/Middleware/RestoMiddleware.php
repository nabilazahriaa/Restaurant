<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class RestoMiddleware
{
    public function handle(Request $request, Closure $next, string $role = null): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!session('role')) {
            session(['role' => Auth::user()->role]);
        }

        if ($role && Auth::user()->role !== $role) {
            return redirect()->route('menus.index')
                             ->with('error', 'Anda tidak punya akses!');
        }

        $layout = Auth::user()->role === 'admin' ? 'layouts.app' : 'layouts.user';
        view::share('layout', $layout);

        return $next($request);
    }
}