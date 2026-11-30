<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Roles disponibles en el sistema.
     */
    public const ROLES = [
        'administrador' => 'Administrador',
        'personal_medico' => 'Personal médico',
        'recepcion' => 'Recepción',
    ];

    /**
     * Obtener los atributos que deben convertirse.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Comprobar si el usuario tiene uno de los roles indicados.
     */
    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }

    /**
     * Obtener el nombre legible del rol.
     */
    public function nombreRol(): string
    {
        return self::ROLES[$this->rol] ?? 'Sin rol';
    }

    /**
     * Relación con el personal médico.
     */
    public function personalMedico()
    {
        return $this->hasOne(PersonalMedico::class);
    }
}
