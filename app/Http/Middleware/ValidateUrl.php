<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateUrl
{
    /**
     * Check that the image url sent from the form is a valid url.
     * If it is not valid, go back to welcome page with an error.
     */
    public function handle(Request $request, Closure $next)
    {
        $url = $request->input('img_url');

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect('/')->with('error', "La URL de la imagen no es válida");
        }

        return $next($request);
    }
}   