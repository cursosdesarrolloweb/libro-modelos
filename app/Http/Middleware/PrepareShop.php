<?php

namespace App\Http\Middleware;

use App\Support\QueryCounter;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Inicia sesión con el primer cliente y cuenta las consultas de cada página. */
class PrepareShop
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::loginUsingId(1);
        QueryCounter::start();

        return $next($request);
    }
}
