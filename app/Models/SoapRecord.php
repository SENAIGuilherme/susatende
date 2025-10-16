<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SoapRecord extends Model
{
    use HasFactory;

    protected $table = 'soap_records';

    protected $fillable = [
        'consulta_id',
        'paciente_id',
        'profissional_id',
        'subjetivo',
        'objetivo',
        'avaliacao',
        'plano',
        'observacoes',
        'registrado_em'
    ];

    protected function casts(): array
    {
        return [
            'registrado_em' => 'datetime',
        ];
    }

    /**
     * Relação com a tabela consultas
     */
    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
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
}
