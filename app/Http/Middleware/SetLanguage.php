<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('lang')) {
            app()->setLocale($request->get('lang'));
            session(['locale' => $request->get('lang')]);
        } elseif (session('locale')) {
            app()->setLocale(session('locale'));
        }

        return $next($request);
    }
}
