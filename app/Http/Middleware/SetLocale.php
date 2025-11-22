<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = Session::get('lang', 'en'); // usa 'en' por defecto si no hay idioma en la sesión
        App::setLocale($locale);

        return $next($request);
    }
}

