<?php

namespace App\Http\Middleware;

use App\Models\Semester;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $semester = Semester::where('periode_aktif', 1)->first();
        $user = $request->user();

        abort_unless($user && $semester && $user->hasRole($roles, $semester->nama), 403);

        return $next($request);
    }
}
