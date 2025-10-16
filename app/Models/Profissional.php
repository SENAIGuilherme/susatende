<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Profissional extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'profissionais';

    protected $fillable = [
        'user_id',
        'professional_registration',
        'specialty',
        'especialidade_id',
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
     * Relação com a tabela especialidades
     */
    public function especialidade()
    {
        return $this->belongsTo(Especialidade::class);
    }

    /**
     * Relação com a tabela consultas
     */
    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }

    /**
     * Relação com a tabela agenda
     */
    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    /**
     * Relação com a tabela bloqueios_agenda
     */
    public function bloqueiosAgenda()
    {
        return $this->hasMany(BloqueioAgenda::class);
    }



    /**
     * Verifica se o profissional está ativo
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Scope para profissionais ativos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Obtém os dias da semana disponíveis formatados
     */
    public function getFormattedAvailableDaysAttribute()
    {
        if (!$this->available_days) {
            return 'Não informado';
        }

        $days = [
            'monday' => 'Segunda-feira',
            'tuesday' => 'Terça-feira',
            'wednesday' => 'Quarta-feira',
            'thursday' => 'Quinta-feira',
            'friday' => 'Sexta-feira',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];

        $availableDays = [];
        foreach ($this->available_days as $day) {
            if (isset($days[$day])) {
                $availableDays[] = $days[$day];
            }
        }

        return implode(', ', $availableDays);
    }
}
