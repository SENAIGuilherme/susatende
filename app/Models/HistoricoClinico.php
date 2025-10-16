<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoricoClinico extends Model
{
    use HasFactory;

    protected $table = 'historico_clinico';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'data_consulta',
        'tipo_consulta',
        'diagnostico',
        'observacoes',
        'medicamentos',
        'exames_solicitados',
        'procedimentos',
        'peso',
        'altura',
        'pressao_arterial',
        'temperatura',
        'frequencia_cardiaca',
        'saturacao_oxigenio',
        'anexos_imagens',
        'resumo_ia',
        'transcricoes',
        'dados_anamnese',
        'retornos_agendados',
    ];

    protected function casts(): array
    {
        return [
            'data_consulta' => 'date',
            'peso' => 'decimal:2',
            'temperatura' => 'decimal:1',
            'frequencia_cardiaca' => 'decimal:2',
            'saturacao_oxigenio' => 'decimal:2',
        ];
    }

    /**
     * Relação com a tabela pacientes
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    /**
     * Relação com a tabela profissionais
     */
    public function profissional()
    {
        return $this->belongsTo(Profissional::class, 'profissional_id');
    }

    /**
     * Relação com a tabela soap_records
     * Busca o registro SOAP baseado no paciente, profissional e data da consulta
     */
    public function soap_record()
    {
        return $this->hasOne(SoapRecord::class, 'paciente_id', 'paciente_id')
            ->where('profissional_id', $this->profissional_id)
            ->whereDate('created_at', $this->data_consulta);
    }/**
     * Calcula o IMC baseado no peso e altura do registro
     */
    public function getImcAttribute()
    {
        if ($this->peso && $this->altura) {
            $heightInMeters = $this->altura / 100;
            return round($this->peso / ($heightInMeters * $heightInMeters), 2);
        }
        return null;
    }

    /**
     * Scope para buscar registros de um paciente específico
     */
    public function scopeForPaciente($query, $pacienteId)
    {
        return $query->where('paciente_id', $pacienteId);
    }

    /**
     * Scope para ordenar por data mais recente
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('data_consulta', 'desc');
    }
}
