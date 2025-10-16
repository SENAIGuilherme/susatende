<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $table = 'agenda';

    protected $fillable = [
        'profissional_id',
        'administrador_id',
        'dias_semana',
        'horario_inicio',
        'horario_fim',
        'duracao_consulta',
        'inicio_pausa',
        'fim_pausa',
        'intervalo_entre_consultas',
        'ativo',
        'data_inicio',
        'data_fim',
    ];

    protected $casts = [
        'dias_semana' => 'array',
        'ativo' => 'boolean',
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'horario_inicio' => 'datetime:H:i:s',
        'horario_fim' => 'datetime:H:i:s',
        'inicio_pausa' => 'datetime:H:i:s',
        'fim_pausa' => 'datetime:H:i:s',
        'duracao_consulta' => 'integer',
        'intervalo_entre_consultas' => 'integer',
    ];

    /**
     * Relacionamento com Profissional
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'profissional_id');
    }

    /**
     * Relacionamento com Administrador
     */
    public function administrador(): BelongsTo
    {
        return $this->belongsTo(Administrador::class, 'administrador_id');
    }

    /**
     * Scope para agendas ativas
     */
    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para agendas válidas em uma data específica
     */
    public function scopeValidasEm($query, $data)
    {
        return $query->where('data_inicio', '<=', $data)
                    ->where(function ($q) use ($data) {
                        $q->whereNull('data_fim')
                          ->orWhere('data_fim', '>=', $data);
                    });
    }

    /**
     * Verifica se a agenda está válida em uma data específica
     */
    public function isValidaEm($data)
    {
        return $this->data_inicio <= $data && 
               ($this->data_fim === null || $this->data_fim >= $data);
    }

    /**
     * Retorna os dias da semana em formato legível
     */
    public function getDiasSemanaLegivel()
    {
        $dias = [
            0 => 'DOM',
            1 => 'SEG',
            2 => 'TER',
            3 => 'QUA',
            4 => 'QUI',
            5 => 'SEX',
            6 => 'SAB'
        ];

        // Verificar se todos os dias da semana estão selecionados
        if (count($this->dias_semana) === 7) {
            return 'Todos os Dias';
        }

        return collect($this->dias_semana)->map(fn($dia) => $dias[$dia])->join(' ');
    }
}
