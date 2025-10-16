<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Profissional;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    /**
     * Lista todas as agendas (para administradores)
     */
    public function index()
    {
        $agendas = Agenda::with(['Profissional.user', 'administrador.user'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        
        return view('admin.agenda.index', compact('agendas'));
    }

    /**
     * Exibe o formulário para criar uma nova agenda
     */
    public function create()
    {
        $profissionais = Profissional::with('user')
                                              ->whereHas('user')
                                              ->get();
        
        return view('admin.agenda.create', compact('profissionais'));
    }

    /**
     * Armazena uma nova agenda no banco de dados
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'profissional_id' => 'required|exists:profissionais,id',
            'dias_semana' => 'required|array|min:1',
            'dias_semana.*' => 'integer|between:0,6',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_fim' => 'required|date_format:H:i|after:horario_inicio',
            'duracao_consulta' => 'required|integer|min:15|max:180',
            'inicio_pausa' => 'nullable|date_format:H:i',
            'fim_pausa' => 'nullable|date_format:H:i|after:inicio_pausa',
            'intervalo_entre_consultas' => 'integer|min:0|max:60',
            'data_inicio' => 'required|date|after_or_equal:today',
            'data_fim' => 'nullable|date|after:data_inicio',
        ]);

        // Validação customizada para pausa
        if ($request->inicio_pausa && $request->fim_pausa) {
            if ($request->inicio_pausa >= $request->horario_fim || $request->fim_pausa <= $request->horario_inicio) {
                return back()->withErrors([
                    'inicio_pausa' => 'O horário de pausa deve estar dentro do horário de funcionamento.'
                ])->withInput();
            }
        }

        // Buscar o administrador logado
        $administrador = Administrador::where('user_id', Auth::id())->first();
        
        if (!$administrador) {
            return back()->withErrors(['error' => 'Apenas administradores podem criar agendas.'])->withInput();
        }

        $validated['administrador_id'] = $administrador->id;
        $validated['intervalo_entre_consultas'] = $validated['intervalo_entre_consultas'] ?? 0;

        DB::transaction(function () use ($validated) {
            Agenda::create($validated);
        });

        return redirect()->route('admin.agenda.index')
                        ->with('success', 'Agenda criada com sucesso!');
    }

    /**
     * Exibe uma agenda específica
     */
    public function show(Agenda $agenda)
    {
        $agenda->load(['Profissional.user', 'administrador.user']);
        return view('admin.agenda.show', compact('agenda'));
    }

    /**
     * Exibe o formulário para editar uma agenda
     */
    public function edit(Agenda $agenda)
    {
        $profissionais = Profissional::with('user')
                                              ->whereHas('user')
                                              ->get();
        
        return view('admin.agenda.edit', compact('agenda', 'profissionais'));
    }

    /**
     * Atualiza uma agenda no banco de dados
     */
    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'profissional_id' => 'required|exists:profissionais,id',
            'dias_semana' => 'required|array|min:1',
            'dias_semana.*' => 'integer|between:0,6',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_fim' => 'required|date_format:H:i|after:horario_inicio',
            'duracao_consulta' => 'required|integer|min:15|max:180',
            'inicio_pausa' => 'nullable|date_format:H:i',
            'fim_pausa' => 'nullable|date_format:H:i|after:inicio_pausa',
            'intervalo_entre_consultas' => 'integer|min:0|max:60',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after:data_inicio',
            'ativo' => 'boolean',
        ]);

        // Validação customizada para pausa
        if ($request->inicio_pausa && $request->fim_pausa) {
            if ($request->inicio_pausa >= $request->horario_fim || $request->fim_pausa <= $request->horario_inicio) {
                return back()->withErrors([
                    'inicio_pausa' => 'O horário de pausa deve estar dentro do horário de funcionamento.'
                ])->withInput();
            }
        }

        $validated['intervalo_entre_consultas'] = $validated['intervalo_entre_consultas'] ?? 0;
        $validated['ativo'] = $request->has('ativo');

        DB::transaction(function () use ($agenda, $validated) {
            $agenda->update($validated);
        });

        return redirect()->route('admin.agenda.index')
                        ->with('success', 'Agenda atualizada com sucesso!');
    }

    /**
     * Remove uma agenda do banco de dados
     */
    public function destroy(Agenda $agenda)
    {
        DB::transaction(function () use ($agenda) {
            $agenda->delete();
        });

        return redirect()->route('admin.agenda.index')
                        ->with('success', 'Agenda excluída com sucesso!');
    }

    /**
     * Ativa/Desativa uma agenda
     */
    public function toggleStatus(Agenda $agenda)
    {
        $agenda->update(['ativo' => !$agenda->ativo]);
        
        $status = $agenda->ativo ? 'ativada' : 'desativada';
        return redirect()->back()
                        ->with('success', "Agenda {$status} com sucesso!");
    }

    /**
     * Lista agendas de um profissional específico
     */
    public function byProfissional($profissionalId)
    {
        $profissional = Profissional::with('user')->findOrFail($profissionalId);
        $agendas = Agenda::where('profissional_id', $profissionalId)
                        ->with(['administrador.user'])
                        ->orderBy('data_inicio', 'desc')
                        ->paginate(10);
        
        return view('admin.agenda.by-profissional', compact('agendas', 'profissional'));
    }
}

