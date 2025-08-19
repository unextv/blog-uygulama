<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (in_array($locale, ['tr', 'en'])) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        } else {
            $sessionLocale = Session::get('locale', 'tr');
            App::setLocale($sessionLocale);
        }

        return $next($request);
    }
}
