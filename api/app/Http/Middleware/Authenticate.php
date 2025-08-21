<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // Si la petición NO espera una respuesta JSON (es decir, es un navegador normal),
        // entonces intenta redirigir a la ruta 'login'.
        // Si SÍ espera JSON (como nuestra app de Next.js), no hagas nada.
        // Laravel automáticamente lanzará una excepción de autenticación,
        // que se convertirá en una respuesta JSON 401 Unauthorized.
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}