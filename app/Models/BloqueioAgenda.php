<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class BloqueioAgenda extends Model
{
    use HasFactory;

    protected $table = 'bloqueios_agenda';

    protected $fillable = [
        'profissional_id',
        'administrador_id',
        'data_bloqueio',
        'data_inicio',
        'data_fim',
        'motivo',
        'status',
        'observacoes_admin',
        'data_solicitacao',
        'data_resposta',
    ];

    protected $casts = [
        'data_bloqueio' => 'date',
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'data_solicitacao' => 'datetime',
        'data_resposta' => 'datetime',
    ];

    // Relacionamentos
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'profissional_id');
    }

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(Administrador::class);
    }

    // Scopes
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeAprovados($query)
    {
        return $query->where('status', 'aprovado');
    }

    public function scopeNegados($query)
    {
        return $query->where('status', 'negado');
    }

    public function scopePorProfissional($query, $profissionalId)
    {
        return $query->where('profissional_id', $profissionalId);
    }

    public function scopePorData($query, $data)
    {
        return $query->where('data_bloqueio', $data);
    }

    // M�todos auxiliares
    public function isPendente(): bool
    {
        return $this->status === 'pendente';
    }

    public function isAprovado(): bool
    {
        return $this->status === 'aprovado';
    }

    public function isNegado(): bool
    {
        return $this->status === 'negado';
    }

    public function getStatusFormatado(): string
    {
        return match($this->status) {
            'pendente' => 'Pendente',
            'aprovado' => 'Aprovado',
            'negado' => 'Negado',
            'cancelado' => 'Cancelado',
            default => 'Desconhecido'
        };
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            'pendente' => 'warning',
            'aprovado' => 'success',
            'negado' => 'danger',
            'cancelado' => 'secondary',
            default => 'secondary'
        };
    }

    public function getTempoEspera(): string
    {
        if ($this->data_resposta) {
            $diff = $this->data_solicitacao->diffForHumans($this->data_resposta, true);
            return "Respondido em {$diff}";
        }
        
        return $this->data_solicitacao->diffForHumans() . ' (aguardando resposta)';
    }

    public function isBloqueioFaixa(): bool
    {
        return $this->data_inicio && $this->data_fim;
    }

    public function getDataFormatada(): string
    {
        if ($this->isBloqueioFaixa()) {
            return $this->data_inicio->format('d/m/Y') . ' at� ' . $this->data_fim->format('d/m/Y');
        }
        
        return $this->data_bloqueio ? $this->data_bloqueio->format('d/m/Y') : 'Data n�o definida';
    }

    public function getQuantidadeDias(): int
    {
        if ($this->isBloqueioFaixa()) {
            return $this->data_inicio->diffInDays($this->data_fim) + 1;
        }
        
        return 1;
    }

    // M�todos est�ticos
    public static function existeBloqueioAprovado($profissionalId, $data): bool
    {
        return self::where('profissional_id', $profissionalId)
                   ->where('status', 'aprovado')
                   ->where(function ($query) use ($data) {
                       // Bloqueio de dia �nico
                       $query->where('data_bloqueio', $data)
                             // Ou bloqueio de faixa que inclui a data
                             ->orWhere(function ($q) use ($data) {
                                 $q->whereNotNull('data_inicio')
                                   ->whereNotNull('data_fim')
                                   ->where('data_inicio', '<=', $data)
                                   ->where('data_fim', '>=', $data);
                             });
                   })
                   ->exists();
    }

    public static function existeSolicitacaoPendente($profissionalId, $data): bool
    {
        return self::where('profissional_id', $profissionalId)
                   ->where('status', 'pendente')
                   ->where(function ($query) use ($data) {
                       // Bloqueio de dia �nico
                       $query->where('data_bloqueio', $data)
                             // Ou bloqueio de faixa que inclui a data
                             ->orWhere(function ($q) use ($data) {
                                 $q->whereNotNull('data_inicio')
                                   ->whereNotNull('data_fim')
                                   ->where('data_inicio', '<=', $data)
                                   ->where('data_fim', '>=', $data);
                             });
                   })
                   ->exists();
    }

    public static function existeConflito($profissionalId, $dataInicio, $dataFim = null): bool
    {
        $query = self::where('profissional_id', $profissionalId)
                     ->whereIn('status', ['pendente', 'aprovado']);

        if ($dataFim) {
            // Verificando faixa de datas
            $query->where(function ($q) use ($dataInicio, $dataFim) {
                // Bloqueio de dia �nico que est� dentro da faixa
                $q->whereBetween('data_bloqueio', [$dataInicio, $dataFim])
                  // Ou bloqueio de faixa que se sobrep�e
                  ->orWhere(function ($subQ) use ($dataInicio, $dataFim) {
                      $subQ->whereNotNull('data_inicio')
                           ->whereNotNull('data_fim')
                           ->where(function ($overlapQ) use ($dataInicio, $dataFim) {
                               $overlapQ->where('data_inicio', '<=', $dataFim)
                                        ->where('data_fim', '>=', $dataInicio);
                           });
                  });
            });
        } else {
            // Verificando dia �nico
            $query->where(function ($q) use ($dataInicio) {
                $q->where('data_bloqueio', $dataInicio)
                  ->orWhere(function ($subQ) use ($dataInicio) {
                      $subQ->whereNotNull('data_inicio')
                           ->whereNotNull('data_fim')
                           ->where('data_inicio', '<=', $dataInicio)
                           ->where('data_fim', '>=', $dataInicio);
                  });
            });
        }

        return $query->exists();
    }
}

