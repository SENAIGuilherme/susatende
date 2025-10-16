<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescricao extends Model
{
    protected $table = 'prescricoes';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'data_prescricao',
        'medicamento',
        'dosagem',
        'frequencia',
        'duracao_tratamento',
        'instrucoes_uso',
        'observacoes',
    ];

    protected $casts = [
        'data_prescricao' => 'date',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'profissional_id');
    }public function scopeForPaciente($query, $pacienteId)
    {
        return $query->where('paciente_id', $pacienteId);
    }

    public function scopeOrderByDate($query, $direction = 'desc')
    {
        return $query->orderBy('data_prescricao', $direction);
    }

    public function scopeByMedicamento($query, $medicamento)
    {
        return $query->where('medicamento', 'like', '%' . $medicamento . '%');
    }
}
