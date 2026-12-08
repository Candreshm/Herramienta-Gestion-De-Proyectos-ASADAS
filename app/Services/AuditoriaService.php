<?php

namespace App\Services;

use App\Models\AuditoriaProyecto;
use App\Models\Proyecto;
use Illuminate\Contracts\Auth\Authenticatable;

class AuditoriaService
{
    public static function registrar(
        Proyecto $proyecto,
        string $accion,
        string $descripcion,
        ?Authenticatable $usuario = null,
        ?string $entidad = null,
        ?int $entidadId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null,
        bool $esCritica = false
    ): AuditoriaProyecto {
        return AuditoriaProyecto::create([
            'proyecto_id' => $proyecto->id,
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $entidadId,
            'descripcion' => $descripcion,
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos' => $datosNuevos,
            'realizado_por_id' => $usuario?->id,
            'es_critica' => $esCritica,
        ]);
    }
}