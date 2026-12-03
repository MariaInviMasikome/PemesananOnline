<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPelanggan
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pelanggan')) {
            return redirect('/');
        }

        return $next($request);
    }
}