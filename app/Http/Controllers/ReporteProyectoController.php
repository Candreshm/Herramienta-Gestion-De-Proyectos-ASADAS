<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\EstadoProyecto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteProyectoController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user &&
            $user->activo &&
            $user->role?->nombre === 'Gerencia',
            403,
            'Acceso denegado. Solo Gerencia puede consultar estos reportes.'
        );

        $filtros = $request->validate([
            'estado' => [
                'nullable',
                'integer',
                'exists:estado_proyectos,id',
            ],
            'prioridad' => [
                'nullable',
                'string',
                'max:50',
            ],
            'criticidad' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $consulta = Proyecto::with('estado');

        if (!empty($filtros['estado'])) {
            $consulta->where(
                'estado_proyecto_id',
                $filtros['estado']
            );
        }

        if (!empty($filtros['prioridad'])) {
            $consulta->where(
                'prioridad',
                $filtros['prioridad']
            );
        }

        if (!empty($filtros['criticidad'])) {
            $consulta->where(
                'criticidad',
                $filtros['criticidad']
            );
        }

        $proyectos = $consulta
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        $estados = EstadoProyecto::orderBy('orden')->get();

        $prioridades = Proyecto::whereNotNull('prioridad')
            ->distinct()
            ->orderBy('prioridad')
            ->pluck('prioridad');

        $criticidades = Proyecto::whereNotNull('criticidad')
            ->distinct()
            ->orderBy('criticidad')
            ->pluck('criticidad');

        return view('reportes.proyectos', compact(
            'proyectos',
            'estados',
            'prioridades',
            'criticidades',
            'filtros'
        ));
    }
}
