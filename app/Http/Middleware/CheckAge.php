<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->query('age');
        
        // Vérifier si l'âge est fourni et s'il est valide
        if (!$age || !is_numeric($age) || $age < 18) {
            return redirect()->route('access.denied');
        }
        
        return $next($request);
    }
}