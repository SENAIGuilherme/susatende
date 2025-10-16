<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'especialidade_id',
        'data_consulta',
        'horario_inicio',
        'horario_fim',
        'status',
        'observacoes_paciente',
        'observacoes_profissional',
        'observacoes_finais',
        'resumo_ia',
        'tipo_consulta',
        'valor',
        'confirmada_paciente',
        'confirmada_profissional',
        'data_agendamento',
        'data_cancelamento',
        'data_conclusao',
        'motivo_cancelamento',
    ];

    protected $casts = [
        'data_consulta' => 'date',
        'horario_inicio' => 'datetime:H:i',
        'horario_fim' => 'datetime:H:i',
        'confirmada_paciente' => 'boolean',
        'confirmada_profissional' => 'boolean',
        'data_agendamento' => 'datetime',
        'data_cancelamento' => 'datetime',
        'data_conclusao' => 'datetime',
        'valor' => 'decimal:2',
    ];

    /**
     * Relacionamento com Paciente
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    /**
     * Relacionamento com Profissional
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'profissional_id');
    }

    /**
     * Relacionamento com Especialidade
     */
    public function especialidade(): BelongsTo
    {
        return $this->belongsTo(Especialidade::class);
    }

    /**
     * Relacionamento com Anamnese
     */
    public function anamnese()
    {
        return $this->hasOne(Anamnese::class);
    }

    /**
     * Scope para consultas de um paciente específico
     */
    public function scopeForPaciente($query, $pacienteId)
    {
        return $query->where('paciente_id', $pacienteId);
    }

    /**
     * Scope para consultas de um profissional específico
     */
    public function scopeForProfissional($query, $profissionalId)
    {
        return $query->where('profissional_id', $profissionalId);
    }

    /**
     * Scope para consultas por status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para consultas futuras
     */
    public function scopeFuturas($query)
    {
        return $query->where('data_consulta', '>=', now()->toDateString())
                    ->where(function($q) {
                        $q->where('data_consulta', '>', now()->toDateString())
                          ->orWhere(function($subQ) {
                              $subQ->where('data_consulta', '=', now()->toDateString())
                                   ->where('horario_inicio', '>', now()->format('H:i'));
                          });
                    });
    }

    /**
     * Scope para consultas passadas
     */
    public function scopePassadas($query)
    {
        return $query->where(function($q) {
            $q->where('data_consulta', '<', now()->toDateString())
              ->orWhere(function($subQ) {
                  $subQ->where('data_consulta', '=', now()->toDateString())
                       ->where('horario_fim', '<', now()->format('H:i'));
              });
        });
    }

    /**
     * Scope para consultas de hoje
     */
    public function scopeHoje($query)
    {
        return $query->where('data_consulta', now()->toDateString());
    }

    /**
     * Scope para ordenar por data e horário
     */
    public function scopeOrdenadaPorDataHorario($query)
    {
        return $query->orderBy('data_consulta', 'asc')
                    ->orderBy('horario_inicio', 'asc');
    }

    /**
     * Verifica se a consulta pode ser confirmada
     */
    public function podeSerConfirmada(): bool
    {
        return $this->status === 'agendada';
    }

    /**
     * Obtém o status formatado para exibição
     */
    public function getStatusFormatado(): string
    {
        $statusMap = [
            'agendada' => 'Agendada',
            'confirmada' => 'Confirmada',
            'em_andamento' => 'Em Andamento',
            'concluida' => 'Concluída',
            'cancelada' => 'Cancelada',
            'faltou' => 'Paciente Faltou'
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    /**
     * Obtém o tipo de consulta formatado
     */
    public function getTipoConsultaFormatado(): string
    {
        $tipoMap = [
            'primeira_vez' => 'Primeira Consulta',
            'retorno' => 'Retorno',
            'urgencia' => 'Urgência',
            'rotina' => 'Consulta de Rotina'
        ];

        return $tipoMap[$this->tipo_consulta] ?? $this->tipo_consulta;
    }

    /**
     * Obtém a cor do badge baseada no status
     */
    public function getStatusBadgeClass(): string
    {
        $classMap = [
            'agendada' => 'badge-warning',
            'confirmada' => 'badge-info',
            'em_andamento' => 'badge-primary',
            'concluida' => 'badge-success',
            'cancelada' => 'badge-danger',
            'faltou' => 'badge-secondary'
        ];

        return $classMap[$this->status] ?? 'badge-secondary';
    }

    /**
     * Verifica se há conflito de horário com outra consulta
     */
    public static function temConflitoHorario($profissionalId, $data, $horarioInicio, $horarioFim, $consultaId = null)
    {
        $query = self::where('profissional_id', $profissionalId)
                    ->where('data_consulta', $data)
                    ->whereNotIn('status', ['cancelada'])
                    ->where(function($q) use ($horarioInicio, $horarioFim) {
                        $q->whereBetween('horario_inicio', [$horarioInicio, $horarioFim])
                          ->orWhereBetween('horario_fim', [$horarioInicio, $horarioFim])
                          ->orWhere(function($subQ) use ($horarioInicio, $horarioFim) {
                              $subQ->where('horario_inicio', '<=', $horarioInicio)
                                   ->where('horario_fim', '>=', $horarioFim);
                          });
                    });

        if ($consultaId) {
            $query->where('id', '!=', $consultaId);
        }

        return $query->exists();
    }

    /**
     * Verifica se a anamnese foi preenchida para esta consulta
     */
    public function temAnamnesePreenchida(): bool
    {
        return $this->anamnese && $this->anamnese->isPreenchida();
    }

    /**
     * Verifica se pode iniciar a videochamada (anamnese preenchida)
     */
    public function podeIniciarVideochamada(): bool
    {
        return $this->temAnamnesePreenchida() && in_array($this->status, ['agendada', 'confirmada']);
    }

    /**
     * Cria ou retorna a anamnese existente para esta consulta
     */
    public function getOrCreateAnamnese()
    {
        if (!$this->anamnese) {
            return $this->anamnese()->create([
                'paciente_id' => $this->paciente_id
            ]);
        }
        return $this->anamnese;
    }
}
