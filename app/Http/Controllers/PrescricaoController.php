<?php
namespace App\Http\Controllers;

use App\Models\Prescricao;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PrescricaoController extends Controller
{
    /**
     * Armazena uma nova prescri��o
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paciente_id' => 'required|exists:pacientes,id',
            'consulta_id' => 'required|exists:consultas,id',
            'medicamento' => 'required|string|max:255',
            'dosagem' => 'required|string|max:255',
            'frequencia' => 'required|string|max:255',
            'duracao_tratamento' => 'required|string|max:255',
            'instrucoes_uso' => 'nullable|string',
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

            $prescricao = Prescricao::create([
                'paciente_id' => $request->paciente_id,
                'profissional_id' => $profissional->id,
                'data_prescricao' => now(),
                'medicamento' => $request->medicamento,
                'dosagem' => $request->dosagem,
                'frequencia' => $request->frequencia,
                'duracao_tratamento' => $request->duracao_tratamento,
                'instrucoes_uso' => $request->instrucoes_uso,
                'observacoes' => $request->observacoes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prescri��o salva com sucesso!',
                'prescricao' => $prescricao
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar prescri��o: ' . $e->getMessage()
            ], 500);
        }
    }
}

