<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Se o usuário não estiver autenticado, deixa passar (será tratado pelo middleware auth)
        if (!$user) {
            return $next($request);
        }
        
        // Se o email não foi verificado, redireciona para a página de aviso
        if (!$user->email_verified_at) {
            return redirect()->route('verification.notice')
                ->with('warning', 'Você precisa verificar seu e-mail antes de acessar esta área.');
        }
        
        return $next($request);
    }
}
