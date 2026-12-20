<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('kullanici_id')) {
            return redirect()->route('role.select');
        }

        if ($request->session()->get('kullanici_rol') !== 'admin') {
            return redirect()->route('role.select')
                ->with('error', 'Bu sayfaya erişim yetkiniz yok.');
        }

        return $next($request);
    }
}