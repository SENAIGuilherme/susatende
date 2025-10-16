<?php
namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Profissional;
use App\Models\Especialidade;
use App\Models\HistoricoClinico;
use App\Models\Exame;
use App\Models\Prescricao;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class PacienteController extends Controller
{


    /**
     * Exibe o painel unificado do paciente
     */
    public function painel()
    {
        return view('shared.painel')->with('userType', 'paciente');
    }

    /**
     * Exibe o formulário de edição de perfil
     */
    public function editProfile()
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        return view('shared.edit-paciente', [
            'user' => $user,
            'paciente' => $paciente,
            'isAdmin' => false,
            'formAction' => route('paciente.profile.update'),
            'cancelUrl' => route('paciente.painel')
        ]);
    }

    /**
     * Atualiza o perfil do paciente
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        if (!$paciente) {
            return redirect()->route('paciente.painel')->with('error', 'Perfil de paciente não encontrado!');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'cpf' => ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 dígitos.');
                }
            }, 'unique:users,cpf,' . $user->id],
            'phone' => 'required|string|max:15',
            'birth_date' => 'required|date|before:today',
            'cns' => 'nullable|string|size:18|regex:/^[0-9]{3}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}$/|unique:pacientes,cns,' . ($paciente ? $paciente->id : 'NULL'),
            'cep' => 'nullable|string|size:9|regex:/^[0-9]{5}-[0-9]{3}$/',
        ]);
        
        DB::transaction(function () use ($user, $paciente, $request) {
            // Atualizar dados básicos do usuário
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'cpf' => $request->cpf,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
            ]);
            
            // Atualizar dados específicos do paciente
            $paciente->update([
                'cns' => $request->cns,
                'cep' => $request->cep,
            ]);
        });
        
        return redirect()->route('paciente.painel')->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Exibe a página de pesquisa de profissionais
     */
    public function searchProfessionals()
    {
        $especialidades = Especialidade::orderBy('nome')->get();
        return view('paciente.search-professionals', compact('especialidades'));
    }

    /**
     * Processa a pesquisa de profissionais
     */
    public function searchResults(Request $request)
    {
        $query = Profissional::with(['user', 'especialidade']);
        
        $searchTerm = $request->input('search');
        // Aceita tanto 'specialty' (do JavaScript) quanto 'especialidade_id' (do formulário)
        $especialidadeId = $request->input('specialty') ?: $request->input('especialidade_id');
        
        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                // Busca por nome do profissional
                $q->whereHas('user', function($userQuery) use ($searchTerm) {
                    $userQuery->where('name', 'LIKE', '%' . $searchTerm . '%');
                })
                // Busca por nome da especialidade
                ->orWhereHas('especialidade', function($espQuery) use ($searchTerm) {
                    $espQuery->where('nome', 'LIKE', '%' . $searchTerm . '%');
                });
            });
        }
        
        if ($especialidadeId) {
            $query->where('especialidade_id', $especialidadeId);
        }
        
        $profissionais = $query->get();
        $especialidades = Especialidade::orderBy('nome')->get();
        
        // Para requisições AJAX, retorna apenas o HTML dos resultados
        if ($request->ajax()) {
            return view('paciente.search-results-partial', compact('profissionais'))->render();
        }
        
        return view('paciente.search-professionals', compact('profissionais', 'especialidades', 'searchTerm', 'especialidadeId'));
    }

    /**
     * Exibe o histórico clínico do paciente
     */
    public function historicoClinico()
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        if (!$paciente) {
            return redirect()->route('paciente.painel')->with('error', 'Perfil de paciente não encontrado!');
        }
        
        $historico = HistoricoClinico::forPaciente($paciente->id)
            ->with(['Profissional.user', 'soap_record'])
            ->recent()
            ->paginate(10);
        
        return view('paciente.historico-clinico', compact('historico'));
    }

    /**
     * Exibe os resultados de exames do paciente
     */
    public function exames()
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        if (!$paciente) {
            return redirect()->route('paciente.painel')->with('error', 'Perfil de paciente não encontrado!');
        }
        
        $resultados = Exame::forPaciente($paciente->id)
            ->with('Profissional.user')
            ->recent()
            ->paginate(10);
        
        return view('paciente.exames', compact('resultados'));
    }

    /**
     * Exibe as prescrições de medicamentos do paciente
     */
    public function prescricoes()
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        if (!$paciente) {
            return redirect()->route('paciente.painel')->with('error', 'Perfil de paciente não encontrado!');
        }
        
        $prescricoes = Prescricao::forPaciente($paciente->id)
            ->with('Profissional.user')
            ->orderByDate()
            ->paginate(10);
        
        return view('paciente.prescricoes', compact('prescricoes'));
    }


}

