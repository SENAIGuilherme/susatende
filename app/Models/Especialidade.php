<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidade extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    /**
     * Scope para especialidades ativas
     */
    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Rela��o com profissionais
     */
    public function profissionais()
    {
        return $this->hasMany(Profissional::class);
    }

    /**
     * Rela��o com consultas
     */
    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }
}

