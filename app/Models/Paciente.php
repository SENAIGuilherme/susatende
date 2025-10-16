<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cns',
        'cep',
    ];

    protected function casts(): array
    {
        return [
            // Sem casts específicos necessários
        ];
    }

    /**
     * Relação com a tabela users
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relação com a tabela historico_clinico
     */
    public function historicoClinico()
    {
        return $this->hasMany(HistoricoClinico::class);
    }

    /**
     * Relação com a tabela exames
     */
    public function exames()
    {
        return $this->hasMany(Exame::class);
    }

    public function prescricoes()
    {
        return $this->hasMany(Prescricao::class);
    }

    /**
     * Relação com a tabela consultas
     */
    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }

    /**
     * Calcula a idade do paciente baseado na birth_date do usuário
     */
    public function getAgeAttribute()
    {
        return $this->user->birth_date ? $this->user->birth_date->age : null;
    }

    /**
     * Calcula o IMC do paciente
     */
    public function getImcAttribute()
    {
        if ($this->weight && $this->height) {
            $heightInMeters = $this->height / 100;
            return round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }
        return null;
    }
}
