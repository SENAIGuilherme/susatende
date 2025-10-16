<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacao extends Model
{
    use HasFactory;

    protected $table = 'notificacoes';

    protected $fillable = [
        'user_id',
        'titulo',
        'mensagem',
        'tipo',
        'lida',
        'url',
        'dados_extras',
        'read_at',
    ];

    protected $casts = [
        'lida' => 'boolean',
        'dados_extras' => 'array',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com o usuário
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para notificações não lidas
     */
    public function scopeNaoLidas($query)
    {
        return $query->where('lida', false);
    }

    /**
     * Scope para notificações lidas
     */
    public function scopeLidas($query)
    {
        return $query->where('lida', true);
    }

    /**
     * Scope para notificações de um usuário específico
     */
    public function scopeDoUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para notificações por tipo
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Marcar notificação como lida
     */
    public function marcarComoLida()
    {
        $this->update([
            'lida' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Marcar notificação como não lida
     */
    public function marcarComoNaoLida()
    {
        $this->update([
            'lida' => false,
            'read_at' => null
        ]);
    }

    /**
     * Obter classe CSS baseada no tipo
     */
    public function getClasseCssAttribute()
    {
        return match($this->tipo) {
            'success' => 'alert-success',
            'warning' => 'alert-warning',
            'error' => 'alert-danger',
            default => 'alert-info',
        };
    }

    /**
     * Obter ícone baseado no tipo
     */
    public function getIconeAttribute()
    {
        return match($this->tipo) {
            'success' => 'fas fa-check-circle',
            'warning' => 'fas fa-exclamation-triangle',
            'error' => 'fas fa-times-circle',
            default => 'fas fa-info-circle',
        };
    }
}
