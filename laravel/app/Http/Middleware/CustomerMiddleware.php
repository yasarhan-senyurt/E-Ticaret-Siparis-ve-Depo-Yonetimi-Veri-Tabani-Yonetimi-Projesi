<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('kullanici_id')) {
            return redirect()->route('login');
        }

        if ($request->session()->get('kullanici_rol') !== 'musteri') {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
