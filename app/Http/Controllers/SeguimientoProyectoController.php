<?php

namespace App\Http\Controllers;

use App\Models\AvanceProyecto;
use App\Models\HitoProyecto;
use App\Models\IncidenciaProyecto;
use App\Models\Proyecto;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeguimientoProyectoController extends Controller
{
    public function index(Proyecto $proyecto): View
    {
        $proyecto->load([
            'hitos.responsable',
            'avances.registradoPor',
            'incidencias.responsable',
            'incidencias.registradoPor',
        ]);

        $usuarios = User::where(
            'activo',
            true
        )
            ->orderBy('name')
            ->get();

        return view(
            'seguimiento.index',
            compact(
                'proyecto',
                'usuarios'
            )
        );
    }

    public function storeHito(
        Request $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'fecha_planificada' => [
                'required',
                'date',
            ],
            'responsable_id' => [
                'nullable',
                'exists:users,id',
            ],
        ]);

        $hito = HitoProyecto::create([
            'proyecto_id' =>
                $proyecto->id,

            'nombre' =>
                $datos['nombre'],

            'descripcion' =>
                $datos['descripcion'] ?? null,

            'fecha_planificada' =>
                $datos['fecha_planificada'],

            'responsable_id' =>
                $datos['responsable_id'] ?? null,

            'estado' =>
                'Pendiente',
        ]);

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'HITO_CREADO',
            descripcion:
                'Se registró un nuevo hito del proyecto.',
            usuario: $request->user(),
            entidad: HitoProyecto::class,
            entidadId: $hito->id,
            datosNuevos: $hito->toArray()
        );

        return back()->with(
            'success',
            'El hito se registró correctamente.'
        );
    }

    public function updateHito(
        Request $request,
        Proyecto $proyecto,
        HitoProyecto $hito
    ): RedirectResponse {
        abort_unless(
            (int) $hito->proyecto_id
                === (int) $proyecto->id,
            404
        );

        $datos = $request->validate([
            'estado' => [
                'required',
                'in:Pendiente,En progreso,Cumplido,Atrasado',
            ],
            'fecha_cumplimiento' => [
                'nullable',
                'date',
            ],
        ]);

        $datosAnteriores = $hito->only([
            'estado',
            'fecha_cumplimiento',
        ]);

        $hito->update($datos);

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'HITO_MODIFICADO',
            descripcion:
                'Se modificó el estado de un hito del proyecto.',
            usuario: $request->user(),
            entidad: HitoProyecto::class,
            entidadId: $hito->id,
            datosAnteriores: $datosAnteriores,
            datosNuevos: $hito->only([
                'estado',
                'fecha_cumplimiento',
            ])
        );

        return back()->with(
            'success',
            'El hito se actualizó correctamente.'
        );
    }

    public function storeAvance(
        Request $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $datos = $request->validate([
            'porcentaje_avance' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'descripcion' => [
                'required',
                'string',
                'max:5000',
            ],
            'fecha' => [
                'required',
                'date',
            ],
        ]);

        $avance = AvanceProyecto::create([
            'proyecto_id' =>
                $proyecto->id,

            'porcentaje_avance' =>
                $datos['porcentaje_avance'],

            'descripcion' =>
                $datos['descripcion'],

            'fecha' =>
                $datos['fecha'],

            'registrado_por_id' =>
                $request->user()->id,
        ]);

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'AVANCE_REGISTRADO',
            descripcion:
                'Se registró un avance del proyecto.',
            usuario: $request->user(),
            entidad: AvanceProyecto::class,
            entidadId: $avance->id,
            datosNuevos: $avance->toArray()
        );

        return back()->with(
            'success',
            'El avance se registró correctamente.'
        );
    }

    public function storeIncidencia(
        Request $request,
        Proyecto $proyecto
    ): RedirectResponse {
        $datos = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:150',
            ],
            'descripcion' => [
                'required',
                'string',
                'max:5000',
            ],
            'nivel_severidad' => [
                'required',
                'in:Baja,Media,Alta,Crítica',
            ],
            'responsable_id' => [
                'nullable',
                'exists:users,id',
            ],
            'fecha_registro' => [
                'required',
                'date',
            ],
        ]);

        $incidencia = IncidenciaProyecto::create([
            'proyecto_id' =>
                $proyecto->id,

            'titulo' =>
                $datos['titulo'],

            'descripcion' =>
                $datos['descripcion'],

            'nivel_severidad' =>
                $datos['nivel_severidad'],

            'estado' =>
                'Abierta',

            'fecha_registro' =>
                $datos['fecha_registro'],

            'responsable_id' =>
                $datos['responsable_id'] ?? null,

            'registrado_por_id' =>
                $request->user()->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | HU-24
        | Una incidencia de severidad Crítica se considera acción crítica.
        |--------------------------------------------------------------------------
        */

        $esCritica =
            $datos['nivel_severidad'] === 'Crítica';

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'INCIDENCIA_REGISTRADA',
            descripcion:
                'Se registró una incidencia de severidad '
                . $datos['nivel_severidad']
                . '.',
            usuario: $request->user(),
            entidad: IncidenciaProyecto::class,
            entidadId: $incidencia->id,
            datosNuevos: $incidencia->toArray(),
            esCritica: $esCritica
        );

        return back()->with(
            'success',
            'La incidencia se registró correctamente.'
        );
    }

    public function updateIncidencia(
        Request $request,
        Proyecto $proyecto,
        IncidenciaProyecto $incidencia
    ): RedirectResponse {
        abort_unless(
            (int) $incidencia->proyecto_id
                === (int) $proyecto->id,
            404
        );

        $datos = $request->validate([
            'estado' => [
                'required',
                'in:Abierta,En atención,Resuelta',
            ],
            'fecha_resolucion' => [
                'nullable',
                'date',
            ],
        ]);

        $datosAnteriores = $incidencia->only([
            'estado',
            'fecha_resolucion',
        ]);

        $incidencia->update($datos);

        /*
        |--------------------------------------------------------------------------
        | Si la incidencia original es crítica, sus cambios mantienen
        | la clasificación crítica en auditoría.
        |--------------------------------------------------------------------------
        */

        $esCritica =
            $incidencia->nivel_severidad === 'Crítica';

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'INCIDENCIA_MODIFICADA',
            descripcion:
                'Se modificó el estado de una incidencia del proyecto.',
            usuario: $request->user(),
            entidad: IncidenciaProyecto::class,
            entidadId: $incidencia->id,
            datosAnteriores: $datosAnteriores,
            datosNuevos: $incidencia->only([
                'estado',
                'fecha_resolucion',
            ]),
            esCritica: $esCritica
        );

        return back()->with(
            'success',
            'La incidencia se actualizó correctamente.'
        );
    }
}