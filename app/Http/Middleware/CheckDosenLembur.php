<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDosenLembur
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Block dosen_tetap from accessing lembur routes
        if (auth()->user()->isDosenTetap()) {
            abort(403, 'Dosen Tetap tidak dapat mengakses menu lembur.');
        }

        return $next($request);
    }
}
