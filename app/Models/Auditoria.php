<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditorias';

    protected $fillable = [
        'usuario_id', 'proyecto_id', 'entidad', 'entidad_id',
        'accion', 'valor_anterior', 'valor_nuevo', 'direccion_ip', 'critica',
    ];

    protected $casts = ['critica' => 'boolean'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public static function registrar(
        string $accion,
        string $entidad,
        ?int $entidadId,
        ?int $proyectoId,
        ?string $anterior = null,
        ?string $nuevo = null,
        bool $critica = false
    ): self {
        return self::create([
            'usuario_id'     => auth()->id(),
            'proyecto_id'    => $proyectoId,
            'entidad'        => $entidad,
            'entidad_id'     => $entidadId,
            'accion'         => $accion,
            'valor_anterior' => $anterior,
            'valor_nuevo'    => $nuevo,
            'direccion_ip'   => request()->ip(),
            'critica'        => $critica,
        ]);
    }
}