<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaProyecto extends Model
{
    protected $table = 'auditorias_proyecto';

    protected $fillable = [
        'proyecto_id',
        'accion',
        'entidad',
        'entidad_id',
        'descripcion',
        'datos_anteriores',
        'datos_nuevos',
        'realizado_por_id',
        'es_critica',
    ];

    protected function casts(): array
    {
        return [
            'datos_anteriores' => 'array',
            'datos_nuevos' => 'array',
            'es_critica' => 'boolean',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(
            Proyecto::class,
            'proyecto_id'
        );
    }

    public function realizadoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'realizado_por_id'
        );
    }
}