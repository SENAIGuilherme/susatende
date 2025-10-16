<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anamnese extends Model
{
    protected $fillable = [
        'consulta_id',
        'paciente_id',
        'idade',
        'sexo',
        'peso',
        'altura',
        'doencas_cronicas',
        'medicamentos_uso',
        'alergias',
        'cirurgias_anteriores',
        'fumante',
        'alcool',
        'atividade_fisica',
        'pressao_arterial',
        'frequencia_cardiaca',
        'temperatura',
        'saturacao_oxigenio',
        'sintomas_principais',
        'inicio_sintomas',
        'intensidade_dor',
        'observacoes',
        'anexos_imagens',
        'preenchida_em',
        'exame_fisico',
        'hipotese_diagnostica',
        'conduta_medica',
        'observacoes_profissional'
    ];

    protected $casts = [
        'idade' => 'integer',
        'peso' => 'decimal:2',
        'altura' => 'decimal:2',
        'temperatura' => 'decimal:1',
        'frequencia_cardiaca' => 'integer',
        'saturacao_oxigenio' => 'integer',
        'intensidade_dor' => 'integer',
        'anexos_imagens' => 'array',
        'preenchida_em' => 'datetime'
    ];

    /**
     * Relacionamento com Consulta
     */
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }

    /**
     * Relacionamento com Paciente
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    /**
     * Calcula o IMC baseado no peso e altura
     */
    public function getImcAttribute(): ?float
    {
        if ($this->peso && $this->altura) {
            return round($this->peso / ($this->altura * $this->altura), 2);
        }
        return null;
    }

    /**
     * Retorna a classificação do IMC
     */
    public function getClassificacaoImcAttribute(): ?string
    {
        $imc = $this->imc;
        if (!$imc) return null;

        if ($imc < 18.5) return 'Abaixo do peso';
        if ($imc < 25) return 'Peso normal';
        if ($imc < 30) return 'Sobrepeso';
        if ($imc < 35) return 'Obesidade grau I';
        if ($imc < 40) return 'Obesidade grau II';
        return 'Obesidade grau III';
    }

    /**
     * Verifica se a anamnese foi preenchida
     */
    public function isPreenchida(): bool
    {
        return !is_null($this->preenchida_em);
    }

    /**
     * Marca a anamnese como preenchida
     */
    public function marcarComoPreenchida(): void
    {
        $this->update(['preenchida_em' => now()]);
    }

    /**
     * Scope para anamneses preenchidas
     */
    public function scopePreenchidas($query)
    {
        return $query->whereNotNull('preenchida_em');
    }

    /**
     * Scope para anamneses não preenchidas
     */
    public function scopeNaoPreenchidas($query)
    {
        return $query->whereNull('preenchida_em');
    }
}
