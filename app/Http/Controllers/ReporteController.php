<?php

namespace App\Http\Controllers;

use App\Models\EstadoProyecto;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Proyecto::query()
            ->with([
                'estado',
                'validacionPresupuestaria',
                'ultimoAvance',
            ])
            ->where('activo', true);

        /*
        |--------------------------------------------------------------------------
        | Filtros HU-20
        |--------------------------------------------------------------------------
        */

        if ($request->filled('buscar')) {
            $buscar = trim($request->input('buscar'));

            $query->where(function ($q) use ($buscar) {
                $q->where(
                    'codigo',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhere(
                    'nombre',
                    'like',
                    '%' . $buscar . '%'
                );
            });
        }

        if ($request->filled('estado')) {
            $query->where(
                'estado_proyecto_id',
                $request->input('estado')
            );
        }

        if ($request->filled('prioridad')) {
            $query->where(
                'prioridad',
                $request->input('prioridad')
            );
        }

        if ($request->filled('criticidad')) {
            $query->where(
                'criticidad',
                $request->input('criticidad')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Datos completos para resúmenes HU-20 / HU-21
        |--------------------------------------------------------------------------
        */

        $datosResumen = (clone $query)->get();

        $totalProyectos = $datosResumen->count();

        $costoEstimadoTotal = $datosResumen->sum(
            fn ($proyecto) =>
                (float) ($proyecto->costo_estimado ?? 0)
        );

        $presupuestoDisponibleTotal = $datosResumen->sum(
            fn ($proyecto) =>
                (float) (
                    $proyecto
                        ->validacionPresupuestaria
                        ?->monto_disponible
                    ?? 0
                )
        );

        $conValidacionPresupuestaria = $datosResumen
            ->filter(
                fn ($proyecto) =>
                    $proyecto->validacionPresupuestaria !== null
            );

        $presupuestoSuficiente = $conValidacionPresupuestaria
            ->filter(
                fn ($proyecto) =>
                    $proyecto
                        ->validacionPresupuestaria
                        ->tienePresupuestoSuficiente()
            )
            ->count();

        $avancesRegistrados = $datosResumen
            ->filter(
                fn ($proyecto) =>
                    $proyecto->ultimoAvance !== null
            );

        $avancePromedio = $avancesRegistrados->isNotEmpty()
            ? round(
                $avancesRegistrados->avg(
                    fn ($proyecto) =>
                        $proyecto
                            ->ultimoAvance
                            ->porcentaje_avance
                ),
                1
            )
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Agrupaciones HU-20
        |--------------------------------------------------------------------------
        */

        $porEstado = $datosResumen
            ->groupBy(
                fn ($proyecto) =>
                    $proyecto->estado?->nombre
                    ?? 'Sin estado'
            )
            ->map->count()
            ->sortDesc();

        $porPrioridad = $datosResumen
            ->groupBy(
                fn ($proyecto) =>
                    $proyecto->prioridad
                    ?: 'Sin prioridad'
            )
            ->map->count()
            ->sortDesc();

        $porCriticidad = $datosResumen
            ->groupBy(
                fn ($proyecto) =>
                    $proyecto->criticidad
                    ?: 'Sin criticidad'
            )
            ->map->count()
            ->sortDesc();

        /*
        |--------------------------------------------------------------------------
        | Tabla detallada paginada
        |--------------------------------------------------------------------------
        */

        $proyectos = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $estados = EstadoProyecto::where(
            'activo',
            true
        )
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();

        return view(
            'reportes.index',
            compact(
                'proyectos',
                'estados',
                'totalProyectos',
                'costoEstimadoTotal',
                'presupuestoDisponibleTotal',
                'presupuestoSuficiente',
                'avancePromedio',
                'porEstado',
                'porPrioridad',
                'porCriticidad'
            )
        );
    }
}