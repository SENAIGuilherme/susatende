<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $userType): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        if ($user->getUserType() !== $userType) {
            // Redireciona para o painel correto baseado no tipo do usuário
            switch ($user->getUserType()) {
                case 'paciente':
                    return redirect()->route('paciente.painel');
                case 'profissional':
                return redirect()->route('profissional.painel');
                case 'administrador':
                    return redirect()->route('admin.painel');
                default:
                    return redirect()->route('login');
            }
        }

        return $next($request);
    }
}

