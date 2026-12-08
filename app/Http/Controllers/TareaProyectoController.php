<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\TareaProyecto;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TareaProyectoController extends Controller
{
    public function index(Proyecto $proyecto): View
    {
        $proyecto->load([
            'tareas.responsable',
            'estado',
        ]);

        $pendientes = $proyecto->tareas
            ->where('estado', 'Pendiente');

        $enProgreso = $proyecto->tareas
            ->where('estado', 'En progreso');

        $completadas = $proyecto->tareas
            ->where('estado', 'Completada');

        $usuarios = User::where('activo', true)
            ->orderBy('name')
            ->get();

        return view(
            'tareas.kanban',
            compact(
                'proyecto',
                'pendientes',
                'enProgreso',
                'completadas',
                'usuarios'
            )
        );
    }

    public function store(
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
                'nullable',
                'string',
                'max:5000',
            ],
            'responsable_id' => [
                'nullable',
                'exists:users,id',
            ],
            'fecha_inicio' => [
                'nullable',
                'date',
            ],
            'fecha_vencimiento' => [
                'nullable',
                'date',
                'after_or_equal:fecha_inicio',
            ],
        ]);

        $tarea = TareaProyecto::create([
            'proyecto_id' => $proyecto->id,
            'titulo' => $datos['titulo'],
            'descripcion' =>
                $datos['descripcion'] ?? null,
            'responsable_id' =>
                $datos['responsable_id'] ?? null,
            'fecha_inicio' =>
                $datos['fecha_inicio'] ?? null,
            'fecha_vencimiento' =>
                $datos['fecha_vencimiento'] ?? null,
            'estado' => 'Pendiente',
        ]);

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'TAREA_CREADA',
            descripcion:
                'Se creó una tarea para el proyecto.',
            usuario: $request->user(),
            entidad: TareaProyecto::class,
            entidadId: $tarea->id,
            datosNuevos: $tarea->toArray()
        );

        return back()->with(
            'success',
            'La tarea se registró correctamente.'
        );
    }

    public function cambiarEstado(
        Request $request,
        Proyecto $proyecto,
        TareaProyecto $tarea
    ): RedirectResponse {
        abort_unless(
            (int) $tarea->proyecto_id
                === (int) $proyecto->id,
            404
        );

        $datos = $request->validate([
            'estado' => [
                'required',
                'in:Pendiente,En progreso,Completada',
            ],
        ]);

        $estadoAnterior = $tarea->estado;

        $tarea->update([
            'estado' => $datos['estado'],
        ]);

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'TAREA_ESTADO_MODIFICADO',
            descripcion:
                'Se modificó el estado de una tarea del proyecto.',
            usuario: $request->user(),
            entidad: TareaProyecto::class,
            entidadId: $tarea->id,
            datosAnteriores: [
                'estado' => $estadoAnterior,
            ],
            datosNuevos: [
                'estado' => $datos['estado'],
            ]
        );

        return back()->with(
            'success',
            'El estado de la tarea se actualizó correctamente.'
        );
    }

    public function destroy(
        Request $request,
        Proyecto $proyecto,
        TareaProyecto $tarea
    ): RedirectResponse {
        abort_unless(
            (int) $tarea->proyecto_id
                === (int) $proyecto->id,
            404
        );

        $datosAnteriores = $tarea->toArray();

        $tareaId = $tarea->id;
        $titulo = $tarea->titulo;

        $tarea->delete();

        /*
        |--------------------------------------------------------------------------
        | HU-24: eliminación de tarea = acción crítica
        |--------------------------------------------------------------------------
        */

        AuditoriaService::registrar(
            proyecto: $proyecto,
            accion: 'TAREA_ELIMINADA',
            descripcion:
                'Se eliminó la tarea "' . $titulo . '".',
            usuario: $request->user(),
            entidad: TareaProyecto::class,
            entidadId: $tareaId,
            datosAnteriores: $datosAnteriores,
            esCritica: true
        );

        return back()->with(
            'success',
            'La tarea se eliminó correctamente.'
        );
    }
}