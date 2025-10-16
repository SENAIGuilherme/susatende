<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exame extends Model
{
    protected $table = 'exames';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'data_exame',
        'tipo_exame',
        'nome_exame',
        'resultado',
        'valores_referencia',
        'observacoes',
        'arquivo_anexo'
    ];

    protected $casts = [
        'data_exame' => 'date'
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
    }/**
     * Scope para filtrar por paciente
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
        return $query->orderBy('data_exame', 'desc');
    }

    /**
     * Scope para filtrar por tipo de exame
     */
    public function scopeByTipo($query, $tipo)
    {
        return $query->where('tipo_exame', $tipo);
    }
}
