<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class ForgetRememberedLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard();

        if (method_exists($guard, 'getRecallerName')) {
            $recallerName = $guard->getRecallerName();

            if ($request->cookies->has($recallerName)) {
                $request->cookies->remove($recallerName);
                Cookie::queue(Cookie::forget($recallerName));
            }
        }

        return $next($request);
    }
}
