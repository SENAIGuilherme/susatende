<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ChatAnexo extends Model
{
    protected $table = 'chat_anexos';
    
    protected $fillable = [
        'consulta_id',
        'remetente_id',
        'tipo_remetente',
        'nome_arquivo',
        'nome_original',
        'caminho_arquivo',
        'tipo_arquivo',
        'mime_type',
        'tamanho_arquivo',
        'descricao',
        'visualizado_paciente',
        'visualizado_profissional',
        'enviado_em',
    ];
    
    protected $casts = [
        'visualizado_paciente' => 'boolean',
        'visualizado_profissional' => 'boolean',
        'enviado_em' => 'datetime',
        'tamanho_arquivo' => 'integer',
    ];
    
    // Relacionamentos
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }
    
    public function remetente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'remetente_id');
    }
    
    // Métodos auxiliares
    public function getUrlArquivoAttribute(): string
    {
        return Storage::url($this->caminho_arquivo);
    }
    
    public function getTamanhoFormatadoAttribute(): string
    {
        $bytes = $this->tamanho_arquivo;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
    
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }
    
    public function isDocument(): bool
    {
        return in_array($this->mime_type, [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain',
        ]);
    }
    
    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }
    
    public function isAudio(): bool
    {
        return str_starts_with($this->mime_type, 'audio/');
    }
    
    public function getIconeAttribute(): string
    {
        if ($this->isImage()) {
            return 'fas fa-image';
        } elseif ($this->isDocument()) {
            return 'fas fa-file-alt';
        } elseif ($this->isVideo()) {
            return 'fas fa-video';
        } elseif ($this->isAudio()) {
            return 'fas fa-volume-up';
        } else {
            return 'fas fa-file';
        }
    }
    
    public function marcarComoVisualizado(string $tipoUsuario): void
    {
        if ($tipoUsuario === 'paciente') {
            $this->update(['visualizado_paciente' => true]);
        } elseif ($tipoUsuario === 'profissional') {
            $this->update(['visualizado_profissional' => true]);
        }
    }
}
