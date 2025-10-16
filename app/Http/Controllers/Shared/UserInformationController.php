<?php
namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Paciente;
use App\Models\Profissional;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserInformationController extends Controller
{
    /**
     * Exibe todas as informações do usuário autenticado
     */
    public function show(): \Illuminate\View\View
    {
        /** @var User $user */
        $user = Auth::user();
        $userInfo = [];

        // Carregar todos os relacionamentos
        $user->load(['paciente', 'profissional.especialidade', 'administrador']);

        // Informações básicas do usuário
        $userInfo['user'] = $user;

        // Buscar informações específicas baseado no tipo de usuário
        if ($user->paciente) {
            $userInfo['paciente'] = $user->paciente;
        } elseif ($user->profissional) {
            $userInfo['profissional'] = $user->profissional;
        } elseif ($user->administrador) {
            $userInfo['administrador'] = $user->administrador;
        }

        return view('shared.profile', compact('userInfo'));
    }
}
