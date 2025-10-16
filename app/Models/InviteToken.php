<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InviteToken extends Model
{
    protected $fillable = [
        'token',
        'email',
        'user_type',
        'user_data',
        'expires_at',
        'used',
        'used_at',
        'created_by'
    ];

    protected $casts = [
        'user_data' => 'array',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'used' => 'boolean'
    ];

    /**
     * Relacionamento com o usuário que criou o token
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Gera um novo token único
     */
    public static function generateToken(): string
    {
        do {
            $token = Str::random(64);
        } while (self::where('token', $token)->exists());

        return $token;
    }

    /**
     * Cria um novo token de convite
     */
    public static function createInvite(string $email, string $userType, array $userData, int $createdBy, int $expiresInHours = 72): self
    {
        return self::create([
            'token' => self::generateToken(),
            'email' => $email,
            'user_type' => $userType,
            'user_data' => $userData,
            'expires_at' => Carbon::now()->addHours($expiresInHours),
            'created_by' => $createdBy
        ]);
    }

    /**
     * Verifica se o token é válido
     */
    public function isValid(): bool
    {
        return !$this->used && $this->expires_at->isFuture();
    }

    /**
     * Marca o token como usado
     */
    public function markAsUsed(): void
    {
        $this->update([
            'used' => true,
            'used_at' => Carbon::now()
        ]);
    }

    /**
     * Busca um token válido
     */
    public static function findValidToken(string $token): ?self
    {
        return self::where('token', $token)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();
    }

    /**
     * Scope para tokens não utilizados
     */
    public function scopeUnused($query)
    {
        return $query->where('used', false);
    }

    /**
     * Scope para tokens não expirados
     */
    public function scopeNotExpired($query)
    {
        return $query->where('expires_at', '>', Carbon::now());
    }

    /**
     * Scope para tokens válidos
     */
    public function scopeValid($query)
    {
        return $query->unused()->notExpired();
    }
}
