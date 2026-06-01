<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->role !== UserRole::Student) {
            abort(403, 'Acesso restrito ao aluno.');
        }

        if ($user->student === null) {
            abort(404, 'Perfil de aluno não encontrado.');
        }

        return $next($request);
    }
}
