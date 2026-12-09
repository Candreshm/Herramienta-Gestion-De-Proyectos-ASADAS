<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'activo',
        'ultimo_acceso',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'ultimo_acceso' => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function proyectosCreados(): HasMany
    {
        return $this->hasMany(
             Proyecto::class,
             'creado_por_id'
        );
    }

    /**
     * Verificar si el usuario es Fiscal
     */
    public function isFiscal(): bool
    {
        return $this->role?->nombre === 'Fiscal';
    }

    /**
     * Verificar si el usuario es Administrador
     */
    public function isAdmin(): bool
    {
        return $this->role?->nombre === 'Administrador';
    }

    /**
     * Verificar si el usuario es Responsable de Proyecto
     */
    public function isResponsibleProject(): bool
    {
        return $this->role?->nombre === 'Responsable de Proyecto';
    }
}
}
