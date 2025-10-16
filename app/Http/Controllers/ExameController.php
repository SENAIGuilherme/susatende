<?php
namespace App\Http\Controllers;

use App\Models\Exame;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ExameController extends Controller
{
    /**
     * Armazena uma nova solicita��o de exame
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paciente_id' => 'required|exists:pacientes,id',
            'consulta_id' => 'required|exists:consultas,id',
            'tipo_exame' => 'required|string|max:255',
            'local' => 'required|string|max:255',
            'urgencia' => 'required|in:Baixa,M�dia,Alta',
            'data_agendamento' => 'nullable|date',
            'descricao' => 'nullable|string',
            'observacoes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();
            $profissional = $user->profissional;

            if (!$profissional) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usu�rio n�o � um profissional'
                ], 403);
            }

            // Verificar se a consulta pertence ao profissional
            $consulta = Consulta::find($request->consulta_id);
            if ($consulta->profissional_id !== $profissional->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado para esta consulta'
                ], 403);
            }

            $exame = Exame::create([
                'paciente_id' => $request->paciente_id,
                'profissional_id' => $profissional->id,
                'data_exame' => $request->data_agendamento ?: now()->format('Y-m-d'),
                'tipo_exame' => $request->tipo_exame,
                'nome_exame' => $request->tipo_exame . ' - ' . $request->local,
                'resultado' => $request->descricao ?: 'Aguardando realiza��o do exame',
                'valores_referencia' => null,
                'observacoes' => $request->observacoes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Exame solicitado com sucesso!',
                'exame' => [
                    'id' => $exame->id,
                    'tipo_exame' => $exame->tipo_exame,
                    'local' => $request->local,
                    'urgencia' => $request->urgencia,
                    'data_agendamento' => $request->data_agendamento,
                    'descricao' => $request->descricao,
                    'observacoes' => $exame->observacoes,
                    'data_solicitacao' => $exame->created_at->format('d/m/Y'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao solicitar exame: ' . $e->getMessage()
            ], 500);
        }
    }
}

