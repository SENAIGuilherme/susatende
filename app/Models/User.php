<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Paciente;
use App\Models\Profissional;
use App\Models\Administrador;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'cpf',
        'phone',
        'birth_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
        ];
    }

    /**
     * Mutator para CPF - sempre salva apenas os dígitos
     */
    public function setCpfAttribute($value)
    {
        $this->attributes['cpf'] = preg_replace('/[^0-9]/', '', $value);
    }

    /**
     * Accessor para CPF - retorna formatado para exibição
     */
    public function getCpfFormattedAttribute()
    {
        $cpf = $this->cpf;
        if (strlen($cpf) === 11) {
            return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
        }
        return $cpf;
    }

    /**
     * Relação com a tabela pacientes
     */
    public function paciente()
    {
        return $this->hasOne(Paciente::class);
    }

    /**
     * Relação com a tabela profissionais
     */
    public function profissional()
    {
        return $this->hasOne(Profissional::class);
    }



    /**
     * Relação com a tabela administradores
     */
    public function administrador()
    {
        return $this->hasOne(Administrador::class);
    }

    /**
     * Verifica se o usuário é um paciente
     */
    public function isPaciente(): bool
    {
        return $this->paciente !== null;
    }

    /**
     * Verifica se o usuário é um profissional
     */
    public function isProfissional(): bool
    {
        return $this->profissional()->exists();
    }

    /**
     * Verifica se o usuário é um administrador
     */
    public function isAdministrador(): bool
    {
        return $this->administrador !== null;
    }

    /**
     * Obtém o tipo de usuário baseado nas relações
     */
    public function getUserType(): string
    {
        if ($this->isPaciente()) {
            return 'paciente';
        }
        if ($this->isProfissional()) {
            return 'profissional';
        }
        if ($this->isAdministrador()) {
            return 'administrador';
        }
        return 'administrador'; // fallback
    }

    /**
     * Verifica se o usuário tem um determinado papel/role
     */
    public function hasRole(string $role): bool
    {
        switch (strtolower($role)) {
            case 'paciente':
                return $this->isPaciente();
            case 'profissional':
                return $this->isProfissional();
            case 'administrador':
            case 'admin':
                return $this->isAdministrador();
            default:
                return false;
        }
    }
}
